# Fallback for the last two slugs: query Wikimedia Commons directly
# (action=query) instead of Openverse, which started returning 401.
$ErrorActionPreference = 'Stop'
$outDir = Join-Path $PSScriptRoot '..\public\images\berita'
New-Item -ItemType Directory -Force -Path $outDir | Out-Null
$ua = 'DenpasarInstituteWebsite/1.0 (contact: webmaster@example.com)'

$topics = [ordered]@{
    '06-wef-reskilling' = 'training workshop people'
    '12-unesco-tvet'    = 'welding training student'
}

foreach ($slug in $topics.Keys) {
    $dest = Join-Path $outDir "$slug.jpg"
    if (Test-Path $dest) { Write-Output "SKIP $slug (exists)"; continue }

    $query = [uri]::EscapeDataString($topics[$slug])
    $api = "https://commons.wikimedia.org/w/api.php?action=query&generator=search&gsrsearch=$query&gsrnamespace=6&gsrlimit=15&prop=imageinfo&iiprop=url|size|mime&iiurlwidth=1200&format=json"
    try {
        $resp = Invoke-RestMethod $api -TimeoutSec 60 -UserAgent $ua
        $pages = $resp.query.pages.PSObject.Properties.Value
        $candidates = $pages | Where-Object {
            $_.imageinfo[0].width -ge 700 -and
            $_.imageinfo[0].height -ge 450 -and
            $_.imageinfo[0].width -gt $_.imageinfo[0].height -and
            $_.imageinfo[0].mime -match 'image/(jpeg|png)'
        } | Select-Object -First 10

        $got = $false
        foreach ($p in $candidates) {
            try {
                $url = $p.imageinfo[0].thumburl
                Invoke-WebRequest $url -OutFile $dest -TimeoutSec 120 -UserAgent $ua
                $kb = [math]::Round((Get-Item $dest).Length / 1KB)
                Write-Output "OK   $slug  ${kb}KB  <- $($p.title)"
                $got = $true
                break
            } catch {
                Write-Output "retry-next $slug : $($_.Exception.Message)"
            }
            Start-Sleep -Seconds 2
        }
        if (-not $got) { Write-Output "MISS $slug (no suitable jpeg)" }
    } catch {
        Write-Output "FAIL $slug : $($_.Exception.Message)"
    }
    Start-Sleep -Seconds 4
}
