param(
    [string] $JarPath = (Join-Path $PSScriptRoot '..\storage\app\diagram-tools\plantuml.jar')
)

$ErrorActionPreference = 'Stop'
$jar = Resolve-Path -LiteralPath $JarPath -ErrorAction Stop
$sourceDirectory = Resolve-Path -LiteralPath (Join-Path $PSScriptRoot '..\docs\diagrams')
$sources = @(Get-ChildItem -LiteralPath $sourceDirectory -Filter '*.puml' |
    Where-Object { $_.Name -ne 'style.puml' } |
    ForEach-Object { $_.FullName })

if ($sources.Count -eq 0) {
    throw 'Không tìm thấy sơ đồ PlantUML.'
}

foreach ($format in @('-tsvg', '-tpng')) {
    & java -jar $jar.Path $format -charset UTF-8 $sources
    if ($LASTEXITCODE -ne 0) {
        throw "PlantUML kết thúc với mã $LASTEXITCODE khi xuất $format."
    }
}

Write-Host "Đã xuất $($sources.Count) sơ đồ SVG và PNG vào $sourceDirectory"
