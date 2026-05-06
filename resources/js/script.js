fetch('/api/students')
    .then(response => response.json())
    .then(data => console.log(data));