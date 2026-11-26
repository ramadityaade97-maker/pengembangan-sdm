# Fourth pass: the last two slugs still missing.
$ErrorActionPreference = 'Stop'
$outDir = Join-Path $PSScriptRoot '..\public\images\berita'
New-Item -ItemType Directory -Force -Path $outDir | Out-Null

$topics = [ordered]@{
    '06-wef-reskilling' = 'adults classroom lecture learning'
    '12-unesco-tvet'    = 'workshop tools technical students'
}

foreach ($slug in $topics.Keys) {
    $dest = Join-Path $outDir "$slug.jpg"
    if (Test-Path $dest) { Write-Output "SKIP $slug (exists)"; continue }

    $query = [uri]::EscapeDataString($topics[$slug])
    $got = $false
    try {
        $api = "https://api.openverse.org/v1/images/?q=$query&license_type=commercial&extension=jpg&source=flickr&page_size=30"
        $resp = Invoke-RestMethod $api -TimeoutSec 90
        $candidates = $resp.results | Where-Object {
            $_.width -ge 800 -and $_.height -ge 500 -and $_.width -gt $_.height
        } | Select-Object -First 10

        foreach ($pick in $candidates) {
            try {
                Invoke-WebRequest $pick.url -OutFile $dest -TimeoutSec 120 -UserAgent 'Mozilla/5.0'
                $kb = [math]::Round((Get-Item $dest).Length / 1KB)
                Write-Output "OK   $slug  $($pick.width)x$($pick.height)  ${kb}KB  <- $($pick.title)"
                $got = $true
                break
            } catch {
                Write-Output "retry-next $slug : $($_.Exception.Message)"
            }
        }
        if (-not $got) { Write-Output "MISS $slug (all candidates failed)" }
    } catch {
        Write-Output "FAIL $slug : $($_.Exception.Message)"
    }
    Start-Sleep -Seconds 3
}
