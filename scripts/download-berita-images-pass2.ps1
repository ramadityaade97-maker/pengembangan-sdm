# Second pass: fills in news images that the first run could not download.
# Skips anything already on disk. Uses wider result pools and skips
# Wikimedia-hosted files, which rate-limited the first pass.
$ErrorActionPreference = 'Stop'
$outDir = Join-Path $PSScriptRoot '..\public\images\berita'
New-Item -ItemType Directory -Force -Path $outDir | Out-Null

$topics = [ordered]@{
    '01-wef-future-of-jobs'      = 'futuristic technology city digital'
    '05-deloitte-human-capital'  = 'office teamwork business handshake'
    '06-wef-reskilling'          = 'training seminar people'
    '07-gartner-ai-rehiring'     = 'robot arm manufacturing automation'
    '08-ilo-youth-employment'    = 'young people students walking campus'
    '09-worldbank-human-capital' = 'school children classroom teacher'
    '10-coursera-online-skills'  = 'woman studying laptop elearning'
    '11-linkedin-career'         = 'business man suit office portrait'
    '12-unesco-tvet'             = 'welding vocational technical school'
}

foreach ($slug in $topics.Keys) {
    $dest = Join-Path $outDir "$slug.jpg"
    if (Test-Path $dest) { Write-Output "SKIP $slug (exists)"; continue }

    $query = [uri]::EscapeDataString($topics[$slug])
    $got = $false
    try {
        $api = "https://api.openverse.org/v1/images/?q=$query&license_type=commercial&extension=jpg&page_size=20"
        $resp = Invoke-RestMethod $api -TimeoutSec 90
        $candidates = $resp.results | Where-Object {
            $_.width -ge 900 -and $_.height -ge 550 -and $_.width -gt $_.height -and
            $_.url -notmatch 'upload\.wikimedia\.org'
        } | Select-Object -First 5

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
