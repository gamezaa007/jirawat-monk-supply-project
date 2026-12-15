$Host.UI.RawUI.WindowTitle = 'Jirawat share link - ห้ามปิดหน้าต่างนี้ระหว่างแชร์'
Write-Host 'กำลังเปิดลิงก์แชร์เว็บ jirawat (ต้องเปิด Laragon และกด Start All ก่อน)...'
$cf = 'C:\Program Files (x86)\cloudflared\cloudflared.exe'
$p = Start-Process $cf -ArgumentList 'tunnel','--no-autoupdate','--protocol','http2','--metrics','127.0.0.1:20241','--url','http://127.0.0.1:80' -NoNewWindow -PassThru -RedirectStandardError "$env:TEMP\cloudflared_jirawat.log"
$h = $null
for ($i = 0; $i -lt 60 -and -not $h; $i++) { Start-Sleep 2; try { $h = (Invoke-RestMethod http://127.0.0.1:20241/quicktunnel -TimeoutSec 2).hostname } catch {} }
if ($h) {
  Write-Host ''
  Write-Host '==============================================' -ForegroundColor Yellow
  Write-Host ("  ลิงก์เว็บ:      https://$h/jirawat/") -ForegroundColor Green
  Write-Host ("  ลิงก์หลังบ้าน:  https://$h/jirawat/wp-admin/") -ForegroundColor Green
  Write-Host '==============================================' -ForegroundColor Yellow
  "https://$h/jirawat/" | Set-Clipboard
  Write-Host '  คัดลอกลิงก์เว็บไว้ในคลิปบอร์ดแล้ว รอ 10-20 วินาทีก่อนเปิดครั้งแรก'
  Write-Host '  ปิดหน้าต่างนี้ = ปิดลิงก์แชร์'
} else { Write-Host 'เปิดลิงก์ไม่สำเร็จ ดู log ที่ %TEMP%\cloudflared_jirawat.log' -ForegroundColor Red }
Wait-Process -Id $p.Id