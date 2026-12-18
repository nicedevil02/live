$ErrorActionPreference = "Stop"

$Root = Split-Path -Parent $MyInvocation.MyCommand.Path
$RepoRoot = Split-Path -Parent $Root
$Sdk = if ($env:ANDROID_HOME) { $env:ANDROID_HOME } elseif ($env:LOCALAPPDATA) { Join-Path $env:LOCALAPPDATA "Android\Sdk" } else { "C:\Android\Sdk" }
$Bt = Join-Path $Sdk "build-tools\36.1.0"
$AndroidJar = Join-Path $Sdk "platforms\android-34\android.jar"
$Keystore = Join-Path $env:USERPROFILE ".android\debug.keystore"

$Aapt2 = Join-Path $Bt "aapt2.exe"
$D8 = Join-Path $Bt "d8.bat"
$ZipAlign = Join-Path $Bt "zipalign.exe"
$ApkSigner = Join-Path $Bt "apksigner.bat"

$Build = Join-Path $Root "build"
$Gen = Join-Path $Build "gen"
$Classes = Join-Path $Build "classes"
$Dex = Join-Path $Build "dex"
$OutApk = Join-Path $RepoRoot "public_html\downloads\talalive-tv-legacy.apk"

foreach ($dir in @($Build, $Gen, $Classes, $Dex)) {
    if (Test-Path $dir) { Remove-Item $dir -Recurse -Force }
    New-Item -ItemType Directory -Path $dir | Out-Null
}
New-Item -ItemType Directory -Force -Path (Split-Path -Parent $OutApk) | Out-Null

Write-Host "[1/6] Compiling resources with aapt2..."
$ResZip = Join-Path $Build "res.zip"
& $Aapt2 compile --dir (Join-Path $Root "res") -o $ResZip
if ($LASTEXITCODE -ne 0) { throw "aapt2 compile failed" }

Write-Host "[2/6] Linking APK skeleton with aapt2..."
$BaseApk = Join-Path $Build "base.apk"
& $Aapt2 link -o $BaseApk -I $AndroidJar --manifest (Join-Path $Root "AndroidManifest.xml") -A (Join-Path $Root "assets") --java $Gen --auto-add-overlay $ResZip
if ($LASTEXITCODE -ne 0) { throw "aapt2 link failed" }

Write-Host "[3/6] Compiling Java 8 sources..."
$JavaFiles = @(Get-ChildItem -Path (Join-Path $Root "src"), $Gen -Filter "*.java" -Recurse | ForEach-Object { $_.FullName })
& javac -source 1.8 -target 1.8 -encoding UTF-8 -bootclasspath $AndroidJar -Xlint:-options -d $Classes $JavaFiles
if ($LASTEXITCODE -ne 0) { throw "javac failed" }

Write-Host "[4/6] Dexing bytecode with d8 (min-api 21)..."
$ClassFiles = @(Get-ChildItem -Path $Classes -Filter "*.class" -Recurse | ForEach-Object { $_.FullName })
& $D8 --min-api 21 --lib $AndroidJar --output $Dex $ClassFiles
if ($LASTEXITCODE -ne 0) { throw "d8 failed" }

Write-Host "[5/6] Packaging classes.dex and aligning..."
Add-Type -AssemblyName System.IO.Compression
Add-Type -AssemblyName System.IO.Compression.FileSystem
$UnalignedApk = Join-Path $Build "unaligned.apk"
Copy-Item $BaseApk $UnalignedApk -Force
$zip = [System.IO.Compression.ZipFile]::Open($UnalignedApk, [System.IO.Compression.ZipArchiveMode]::Update)
try {
    [System.IO.Compression.ZipFileExtensions]::CreateEntryFromFile($zip, (Join-Path $Dex "classes.dex"), "classes.dex", [System.IO.Compression.CompressionLevel]::Optimal) | Out-Null
} finally {
    $zip.Dispose()
}

$AlignedApk = Join-Path $Build "aligned.apk"
& $ZipAlign -f -p 4 $UnalignedApk $AlignedApk
if ($LASTEXITCODE -ne 0) { throw "zipalign failed" }

Write-Host "[6/6] Signing v1+v2+v3 APK with apksigner..."
& $ApkSigner sign --ks $Keystore --ks-key-alias androiddebugkey --ks-pass pass:android --key-pass pass:android --v1-signing-enabled true --v2-signing-enabled true --min-sdk-version 21 --out $OutApk $AlignedApk
if ($LASTEXITCODE -ne 0) { throw "apksigner failed" }

$Idsig = "$OutApk.idsig"
if (Test-Path $Idsig) { Remove-Item $Idsig -Force }

$size = (Get-Item $OutApk).Length
Write-Host "Built $OutApk ($size bytes)"
