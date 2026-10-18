$ErrorActionPreference = 'Stop'
$projectRoot = Split-Path -Parent $PSScriptRoot
$mysqlExecutable = 'C:\Program Files\MySQL\MySQL Server 8.4\bin\mysqld.exe'
$configPath = 'C:\ProgramData\MySQL\EMobilityFYP\my.ini'
if (-not (Test-Path -LiteralPath $mysqlExecutable) -or -not (Test-Path -LiteralPath $configPath)) {
    throw 'MySQL FYP belum dikonfigurasi pada komputer ini. Lihat docs/ENVIRONMENT.md.'
}
$connection = [System.Net.Sockets.TcpClient]::new()
try {
    $connection.Connect('127.0.0.1', 3306)
    Write-Output 'Port 3306 sudah aktif. Sahkan sambungan melalui php -d extension=intl artisan db:show.'
    exit 0
} catch [System.Net.Sockets.SocketException] {
    # Start only when the local port is free; never stop an existing database process.
} finally {
    $connection.Dispose()
}
$logDirectory = Join-Path $projectRoot '.local\logs'
[System.IO.Directory]::CreateDirectory($logDirectory) | Out-Null
$databaseProcess = Start-Process -FilePath $mysqlExecutable -ArgumentList @("--defaults-file=`"$configPath`"", '--console') -WindowStyle Hidden -PassThru -RedirectStandardOutput (Join-Path $logDirectory 'mysql-process.out.log') -RedirectStandardError (Join-Path $logDirectory 'mysql-process.err.log')
Write-Output "MySQL sedang dimulakan dalam latar (PID $($databaseProcess.Id)). Sahkan: php -d extension=intl artisan db:show"
