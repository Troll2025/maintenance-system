
<!DOCTYPE html>
<html>
<head>
    <title>Maintenance Request Details</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            padding: 30px;
        }

        .container {
            max-width: 700px;
            margin: 40px auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 6px #ddd;
        }

        h1 {
            color: #333;
        }

        .detail {
            margin: 15px 0;
            padding: 12px;
            background: #f8f9fa;
            border-radius: 5px;
        }

        .back {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 15px;
            background: #007bff;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }

        #message {
            color: #666;
        }
    </style>
</head>
<body>

<div class="container">
    <h1>Maintenance Request Details</h1>

    <div id="details">
        <p id="message">Loading request details...</p>
    </div>

    <a href="/requests" class="back">Back to Requests</a>
</div>

<script>
    const requestId = window.location.pathname.split('/').pop();

    fetch(`/api/maintenance-requests/${requestId}`)
        .then(response => response.json())
        .then(result => {
            const container = document.getElementById('details');

            if (!result.success) {
                container.innerHTML = '<p id="message">Maintenance request not found.</p>';
                return;
            }

            const request = result.data;

            container.innerHTML = `
                <div class="detail"><strong>ID:</strong> ${request.id}</div>
                <div class="detail"><strong>Title:</strong> ${request.title}</div>
                <div class="detail"><strong>Description:</strong> ${request.description}</div>
                <div class="detail"><strong>Location:</strong> ${request.location}</div>
                <div class="detail"><strong>Status:</strong> ${request.status}</div>
            `;
        })
        .catch(error => {
            document.getElementById('details').innerHTML =
                '<p id="message">Error loading request details.</p>';
        });
</script>

</body>
</html>
