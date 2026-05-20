<!DOCTYPE html>
<html>
<head>
    <title>Test Firebase Notifications</title>
</head>
<body>
<h2>Test Firebase Notification Channel</h2>
<div id=\"output\">Sending test packet...</div>

<script>
fetch('api/notify/index.php', {
  method: 'POST',
  headers: { 'Content-Type': 'application/json' },
  body: JSON.stringify({
    fcm_token: 'test-token',
    title: 'Match Found!',
    body: 'Someone found your lost Black Umbrella.'
  })
})
.then(res => res.text())
.then(text => {
  document.getElementById('output').innerHTML = '<pre>' + text + '</pre>';
})
.catch(err => {
  document.getElementById('output').innerHTML = 'Error: ' + err;
});
</script>
</body>
</html>