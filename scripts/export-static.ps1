# Ekspor website laravelstudy (Denpasar Institute) menjadi situs statis di docs/.
# Folder docs/ dipakai GitHub Pages (Settings -> Pages -> branch main, folder /docs).
# Jalankan dari folder proyek:
#   powershell -ExecutionPolicy Bypass -File scripts\export-static.ps1
$ErrorActionPreference = 'Stop'

$root = Split-Path -Parent $PSScriptRoot
$docs = Join-Path $root 'docs'
$port = 8124
$origin = "http://127.0.0.1:$port"
$sitePath = '/pengembangan-sdm'
$baseUrl = 'https://ramadityaade97-maker.github.io/pengembangan-sdm'
$formRecipient = 'halo@denpasarinstitute.com'

$routes = @(
    @{ Path = '/';             Out = 'index.html' },
    @{ Path = '/sop';          Out = 'sop/index.html' },
    @{ Path = '/interview';    Out = 'interview/index.html' },
    @{ Path = '/diklat';       Out = 'diklat/index.html' },
    @{ Path = '/lokakarya';    Out = 'lokakarya/index.html' },
    @{ Path = '/training';     Out = 'training/index.html' },
    @{ Path = '/sdm';          Out = 'sdm/index.html' },
    @{ Path = '/tailor';       Out = 'tailor/index.html' },
    @{ Path = '/karir-dosen';  Out = 'karir-dosen/index.html' },
    @{ Path = '/kolaborasi';   Out = 'kolaborasi/index.html' }
)

function Convert-ToStaticHtml {
    param([string]$Html)

    # asset()/route() menghasilkan URL localhost saat halaman dirender.
    $Html = $Html.Replace($origin, $baseUrl)

    # Link yang ditulis manual memakai "/" (root domain). Di GitHub Pages
    # project site, alamatnya berada di bawah /pengembangan-sdm/.
    $Html = $Html -replace 'href="/(?![/])', "href=`"$sitePath/"
    $Html = $Html -replace 'src="/(?![/])', "src=`"$sitePath/"
    $Html = $Html -replace 'action="/(?![/])', "action=`"$sitePath/"

    return $Html
}

if (Test-Path $docs) {
    Remove-Item -Recurse -Force $docs
}
New-Item -ItemType Directory -Force -Path $docs | Out-Null

$server = Start-Process php -ArgumentList '-S', "127.0.0.1:$port", '-t', 'public' -WorkingDirectory $root -PassThru -WindowStyle Hidden

try {
    Start-Sleep -Seconds 3
    $kolaborasiHtml = $null

    foreach ($route in $routes) {
        $url = "$origin$($route.Path)"
        $response = Invoke-WebRequest -Uri $url -UseBasicParsing -TimeoutSec 120
        $html = Convert-ToStaticHtml -Html $response.Content

        if ($route.Path -eq '/kolaborasi') {
            # Formulir statis tidak punya server Laravel. FormSubmit mengirim
            # isian ke email lembaga tanpa perlu backend atau database.
            $formReplacement = @"
<form method="POST" action="https://formsubmit.co/$formRecipient" novalidate>
                            <input type="hidden" name="_subject" value="Pengajuan Kolaborasi - Denpasar Institute">
                            <input type="hidden" name="_template" value="table">
                            <input type="hidden" name="_next" value="$baseUrl/kolaborasi-terkirim/">
"@
            $html = $html -replace '<form method="POST" action="[^"]*" novalidate>', $formReplacement
            $html = $html -replace '\s*<input type="hidden" name="_token" value="[^"]*" autocomplete="off">', ''
            $kolaborasiHtml = $html
        }

        $outFile = Join-Path $docs $route.Out
        New-Item -ItemType Directory -Force -Path (Split-Path -Parent $outFile) | Out-Null
        [System.IO.File]::WriteAllText($outFile, $html, (New-Object System.Text.UTF8Encoding($false)))
        Write-Host "OK $($route.Path) -> $($route.Out)"
    }

    # Halaman konfirmasi setelah FormSubmit mengirim email.
    $thanksMain = @"
<main id="main">
    <section class="page-head">
        <div class="wrap-narrow">
            <h1>Pengajuan Terkirim</h1>
            <p class="page-head-lede">Terima kasih. Ringkasan kebutuhan Anda sudah kami terima.</p>
        </div>
    </section>
    <section class="section-body">
        <div class="wrap-narrow">
            <div class="notice notice-ok" role="status">
                <h2>Pengajuan Anda sudah tercatat</h2>
                <p>
                    Tim kami akan membaca ringkasan yang Anda kirim dan menindaklanjuti
                    lewat alamat email yang Anda cantumkan.
                </p>
                <p class="notice-aside">
                    Kalau ingin lebih cepat, Anda juga bisa langsung menulis ke
                    <a href="mailto:$formRecipient">$formRecipient</a>
                    atau menelepon <a href="tel:087865309966">087865309966</a>.
                </p>
            </div>
            <p><a href="$baseUrl/">Kembali ke beranda</a></p>
        </div>
    </section>
</main>
"@
    $thanksHtml = $kolaborasiHtml -replace '(?s)<main id="main">.*?</main>', $thanksMain
    $thanksHtml = $thanksHtml -replace '<title>.*?</title>', '<title>Pengajuan Terkirim | Denpasar Institute</title>'
    $thanksFile = Join-Path $docs 'kolaborasi-terkirim\index.html'
    New-Item -ItemType Directory -Force -Path (Split-Path -Parent $thanksFile) | Out-Null
    [System.IO.File]::WriteAllText($thanksFile, $thanksHtml, (New-Object System.Text.UTF8Encoding($false)))
    Write-Host 'OK /kolaborasi-terkirim -> kolaborasi-terkirim/index.html'

    foreach ($asset in @('css', 'js', 'images')) {
        Copy-Item (Join-Path $root "public\$asset") (Join-Path $docs $asset) -Recurse -Force
    }
    Copy-Item (Join-Path $root 'public\favicon.ico') (Join-Path $docs 'favicon.ico') -Force
    Copy-Item (Join-Path $root 'public\robots.txt') (Join-Path $docs 'robots.txt') -Force
    New-Item -ItemType File -Force -Path (Join-Path $docs '.nojekyll') | Out-Null

    Write-Host ''
    Write-Host 'Selesai: docs/index.html dan semua aset sudah diperbarui.'
    Write-Host 'Langkah berikutnya: git add docs scripts/export-static.ps1'
    Write-Host '                   git commit -m "Tambah situs statis docs untuk GitHub Pages"'
    Write-Host '                   git push origin main'
}
finally {
    Stop-Process -Id $server.Id -Force -ErrorAction SilentlyContinue
}
