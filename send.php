<?php ?>
<!DOCTYPE html>
<html lang="ko">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Send Mail v1.0</title>
<link rel="stylesheet" href="4/w3.css">
<style>
  body { background:#f5f7fa; font-family: 'Segoe UI', sans-serif; }
  .mail-card { max-width:800px; margin:40px auto; padding:40px; border-radius:16px; }
  .w3-input { border-radius:8px; }
  .form-row { margin-bottom:20px; }
  .checkbox-group label { margin-right:20px; }
  .action-btns button { margin-right:10px; border-radius:8px; }
</style>
</head>
<body>

<div class="w3-card-4 w3-white mail-card w3-animate-opacity">
  <h2 class="w3-center w3-text-blue">📧 Send Mail v1.1</h2>
  <form method="post">
    
    <div class="form-row">
      <textarea class="w3-input w3-border" name="fname" placeholder="From Name"></textarea>
    </div>

    <div class="form-row">
      <input class="w3-input w3-border" name="fmail" type="email" placeholder="From Email">
    </div>

    <div class="form-row">
      <textarea rows="5" class="w3-input w3-border" name="tomail" placeholder="To Emails (line separated)"></textarea>
    </div>

    <div class="form-row">
      <input class="w3-input w3-border" name="subject" type="text" placeholder="Subject">
    </div>

    <div class="form-row">
      <textarea rows="8" class="w3-input w3-border" name="message" placeholder="Message"></textarea>
    </div>

    <div class="form-row checkbox-group">
      <label><input name="html" class="w3-check" type="checkbox" checked> HTML</label>
      <label><input name="ssl"  class="w3-check" type="checkbox" checked> SSL</label>
      <label><input name="tls"  class="w3-check" type="checkbox"> TLS</label>
      <input class="w3-input w3-border" style="width:100px; display:inline-block; margin-left:20px;" name="port" type="text" placeholder="Port">
    </div>

    <div class="action-btns w3-center">
      <button class="w3-button w3-blue w3-ripple" formaction="index.php">Send</button>
      <button class="w3-button w3-red w3-ripple" formaction="checkemail.php">Check Email</button>
    </div>
  </form>
</div>

</body>
</html>
