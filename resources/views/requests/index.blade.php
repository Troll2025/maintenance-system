
<!DOCTYPE html>
<html>
<head>
    <title>Maintenance Requests</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            padding: 30px;
        }

        h1 {
            color: #333;
            text-align: center;
        }

        .container {
            max-width: 900px;
            margin: auto;
        }

        .request {
            background: white;
            padding: 20px;
            margin: 15px 0;
            border-radius: 8px;
            box-shadow: 0 2px 5px #ddd;
        }

        .request a {
            display: inline-block;
            margin-top: 10px;
            color: white;
            background: #007bff;
            padding: 8px 15px;
            text-decoration: none;
            border-radius: 5px;
        }

        #message {
            text-align: center;
            color: #666;
        }
    </style>
</head>
<body>

<div class="container">
    <h1>Maintenance Requests</h1>

    <div id="requests">
        <p id="message">Loading requests...</p>
    </div>
</div>

<script>
    fetch('/api/maintenance-requests')
        .then(response => response.json())
        .then(result => {
            const container = document.getElementById('requests');
            container.innerHTML = '';

            if (!result.success || result.data.length === 0) {
                container.innerHTML = '<p id="message">No maintenance requests found.</p>';
                return;
            }

            result.data.forEach(request => {
                container.innerHTML += `
                    <div class="request">
                        <h2>${request.title}</h2>
                        <p><strong>Location:</strong> ${request.location}</p>
                        <p><strong>Status:</strong> ${request.status}</p>
                        <a href="/requests/${request.id}">View Details</a>
                    </div>
                `;
            });
        })
        .catch(error => {
            document.getElementById('requests').innerHTML =
                '<p id="message">Error loading requests.</p>';
        });
</script>

</body>
</html>
