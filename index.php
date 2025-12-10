<!DOCTYPE html>
<html>
<head>
    <title>Gym Membership</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #ffffffff;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .form-container {
            background: white;
            width: 400px;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0px 0px 10px #b9b9b9ff;
            text-align: center;
        }
        h2 {
            margin-top: 0;
        }
        input, select {
            width: 100%;
            padding: 10px;
            margin: 8px 0;
            border-radius: 5px;
            border: 1px solid #000000ff;
        }
        button {
            width: 100%;
            padding: 12px;
            background: #1a75ff;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }
        button:hover {
            background: #005ce6;
        }
        .price-box {
            background: #eef4ff;
            padding: 10px;
            margin-top: 10px;
            border-radius: 5px;
            font-weight: bold;
        }
    </style>
    <script>
        function updatePrice() {
            const membership = document.getElementById("membership").value;
            const priceList = {
                "daily": 79,
                "weekly": 299,
                "monthly_basic": 999,
                "quarterly": 1999,
                "annual_premium": 3999
            };
            document.getElementById("price").innerHTML = "₱" + priceList[membership];
        }
    </script>
</head>
<body>

<div class="form-container">
    <h2>🏋️ Gym Membership Form</h2>

    <form action="submit.php" method="POST">

        <input type="text" name="fname" placeholder="First Name" required>
        <input type="text" name="lname" placeholder="Last Name" required>

        <input type="text" name="address" placeholder="Address" required>

        <input type="email" name="email" placeholder="Email" required>

        <input type="text" name="emergency" placeholder="Emergency Contact Info" required>

        <label><b>Membership Type:</b></label>
        <select name="membership" id="membership" onchange="updatePrice()" required>
            <option value="">Select Option</option>
            <option value="daily">Daily</option>
            <option value="weekly">Weekly</option>
            <option value="monthly_basic">Monthly Basic</option>
            <option value="quarterly">Quarterly</option>
            <option value="annual_premium">Annual Premium</option>
        </select>

        <div class="price-box">
            Price: <span id="price">₱0</span>
        </div>

        <button type="submit">Submit Application</button>

    </form>
</div>

</body>
</html>
