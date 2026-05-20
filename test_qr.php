<!DOCTYPE html>
<html>
<head>
    <title>Test Verification QR Generation</title>
</head>
<body>

<h2>Test QR Code Association</h2>
<div id="output">Loading resource matrix...</div>

<script>
fetch('api/claims/index.php', {
  method: 'PUT',
  headers: { 'Content-Type': 'application/json' },
  body: JSON.stringify({ claim_id: 2 })
})
.then(res => {
  document.getElementById('output').innerHTML += '<p>Status Code: ' + res.status + '</p>';
  return res.text();
})
.then(text => {
  document.getElementById('output').innerHTML += '<pre>' + text + '</pre>';
  try {
    const data = JSON.parse(text);
    if (data.qr_code_url) {
      document.getElementById('output').innerHTML += '<br><img src="' + data.qr_code_url + '" alt="QR Verification Vector">';
    }
  } catch(e) {
    document.getElementById('output').innerHTML += '<p>JSON parsing failure: ' + e + '</p>';
  }
})
.catch(err => {
  document.getElementById('output').innerHTML += '<p style="color:red">Network Exception: ' + err + '</p>';
});
</script>

</body>
</html>