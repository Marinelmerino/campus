<!DOCTYPE html>
<html>
<head>
    <title>Test Claim Route</title>
</head>
<body>

<h2>Test Claim Entry Point</h2>

<script>
fetch('api/claims/index.php', {
  method: 'POST',
  headers: { 'Content-Type': 'application/json' },
  body: JSON.stringify({
    item_id: 1,
    claimant_id: 1
  })
})
.then(res => res.json())
.then(data => document.body.innerHTML += '<pre>' + JSON.stringify(data, null, 2) + '</pre>')
.catch(err => document.body.innerHTML += '<p>Error: ' + err + '</p>');
</script>

</body>
</html>