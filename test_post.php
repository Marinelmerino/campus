<!DOCTYPE html>
<html>
<head>
    <title>Test Add Item Post</title>
</head>
<body>

<h2>Test Post Item Routing</h2>

<script>
fetch('api/items/index.php', {
  method: 'POST',
  headers: { 'Content-Type': 'application/json' },
  body: JSON.stringify({
    user_id: 1,
    type: 'found',
    name: 'Blue Water Bottle',
    description: 'Found near the canteen',
    category: 'Accessories',
    location: 'Canteen',
    photo_url: ''
  })
})
.then(res => res.json())
.then(data => document.body.innerHTML += '<pre>' + JSON.stringify(data, null, 2) + '</pre>')
.catch(err => document.body.innerHTML += '<p>Error: ' + err + '</p>');
</script>

</body>
</html>