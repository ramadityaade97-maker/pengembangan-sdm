# Downloads CC-licensed news illustrations from the Openverse API into
# public/images/berita/. One image per news card on the homepage.
$ErrorActionPreference = 'Stop'
$outDir = Join-Path $PSScriptRoot '..\public\images\berita'
New-Item -ItemType Directory -Force -Path $outDir | Out-Null

# slug -> search query, matched to each card's topic
$topics = [ordered]@{
    '01-wef-future-of-jobs'      = 'artificial intelligence robot technology'
    '02-ilo-green-skills'        = 'solar panel worker renewable energy'
    '03-oecd-skills-shortage'    = 'business people meeting office'
    '04-pwc-ai-workers'          = 'person working laptop computer office'
    '05-deloitte-human-capital'  = 'business team collaboration discussion'
    '06-wef-reskilling'          = 'adult training classroom presentation'
    '07-gartner-ai-rehiring'     = 'industrial robot automation factory'
    '08-ilo-youth-employment'    = 'young graduates students university'
    '09-worldbank-human-capital' = 'children classroom learning school'
    '10-coursera-online-skills'  = 'online learning student laptop study'
    '11-linkedin-career'         = 'professional business people networking'
    '12-unesco-tvet'             = 'vocational training workshop students'
}

foreach ($slug in $topics.Keys) {
    $query = [uri]::EscapeDataString($topics[$slug])
    $dest = Join-Path $outDir "$slug.jpg"
    if (Test-Path $dest) { Write-Output "SKIP $slug (exists)"; continue }

    try {
        $api = "https://api.openverse.org/v1/images/?q=$query&license_type=commercial&extension=jpg&size=large&page_size=8"
        $resp = Invoke-RestMethod $api -TimeoutSec 90
        $pick = $resp.results |
            Where-Object { $_.width -ge 1000 -and $_.height -ge 600 -and $_.width -gt $_.height } |
            Select-Object -First 1
        if (-not $pick) { Write-Output "MISS $slug (no landscape result)"; continue }

        Invoke-WebRequest $pick.url -OutFile $dest -TimeoutSec 120 -UserAgent 'Mozilla/5.0'
        $kb = [math]::Round((Get-Item $dest).Length / 1KB)
        Write-Output "OK   $slug  $($pick.width)x$($pick.height)  ${kb}KB  <- $($pick.title)"
    } catch {
        Write-Output "FAIL $slug : $($_.Exception.Message)"
    }
}
