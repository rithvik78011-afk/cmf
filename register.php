<!DOCTYPE html>
<html>
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Community Volunteer Registration</title>

    <style>
        body {
            font-family: Verdana, Geneva, Tahoma, sans-serif;
            color: #1b1b1b;
            background-color: #eaf2fb;
            margin: 0;
        }

        h1 {
            text-align: center;
            text-transform: capitalize;
            font-size: 24px;
            color: white;
            background-color: #0b3c74;
            margin: 0;
            padding: 22px 10px;
            border-top: 6px solid #ff9933;
            border-bottom: 6px solid #138808;
        }

        form, .result {
            width: 60%;
            max-width: 750px;
            margin: 30px auto;
            padding: 25px;
            background-color: white;
            line-height: 30px;
            border: 1px solid #b7cde6;
            border-top: 5px solid #1257a6;
            border-radius: 6px;
            box-shadow: 0 3px 10px rgba(11, 60, 116, 0.15);
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            text-align: left;
            width: 25%;
        }

        td {
            width: 75%;
        }

        label, .result th {
            color: #0b3c74;
            font-size: 14px;
        }

        hr {
            display: none;
        }

        .heading {
            text-align: center;
            font-size: 16px;
            color: white;
            background-color: #1257a6;
            padding: 6px;
        }

        input, select {
            border: 1px solid #8aa9cc;
            border-radius: 4px;
            width: 85%;
            padding: 8px;
            margin: 8px 5px;
            box-sizing: border-box;
        }

        input:focus, select:focus {
            background-color: #eef6ff;
            border-color: #1257a6;
            outline: 2px solid #6ea8e8;
        }

        input[type="submit"],
        input[type="reset"] {
            width: auto;
            padding: 10px 28px;
            text-transform: uppercase;
            font-weight: bold;
            cursor: pointer;
            border: 2px solid #0b3c74;
        }

        input[type="submit"] {
            background-color: #0b3c74;
            color: white;
        }

        input[type="reset"] {
            background-color: white;
            color: #0b3c74;
        }

        .req {
            color: #c62828;
            font-size: 15px;
        }

        .buttons {
            text-align: center;
        }

        @media (max-width: 700px) {
            form, .result {
                width: 92%;
                padding: 12px;
                box-sizing: border-box;
            }
        }
    </style>
</head>

<body>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $details = array(
        "Name" => "fullname",
        "USN" => "usn",
        "Email" => "email",
        "Phone" => "phone",
        "Date of Birth" => "bday",
        "Activity" => "activity",
        "Availability" => "days"
    );

    echo "<h1>Registration Successful</h1>";
    echo '<table class="result">';

    foreach ($details as $label => $field) {
        $value = htmlspecialchars($_POST[$field] ?? "");
        echo "<tr><th>$label</th><td>$value</td></tr>";
    }

    echo "</table>";

    echo '<p class="buttons"><a href="register.php">Back to form</a></p>';

} else {
?>

    <h1>Community Volunteer Registration Form</h1>

    <form method="post" action="">

        <table>

            <tr>
                <th colspan="2" class="heading">
                    Personal Details
                    <hr>
                </th>
            </tr>

            <tr>
                <th><label for="fname">Name</label></th>
                <td>
                    <input type="text" name="fullname"
                    id="fname" required>
                    <span class="req">*</span>
                </td>
            </tr>

            <tr>
                <th><label for="usn">USN</label></th>
                <td>
                    <input type="text" name="usn"
                    id="usn"
                    pattern="1[A-Z]{2}[0-9]{2}[A-Z]{2}[0-9]{3}"
                    placeholder="eg. 1CR25CS100"
                    required>
                    <span class="req">*</span>
                </td>
            </tr>

            <tr>
                <th><label for="femail">Email</label></th>
                <td>
                    <input type="email" name="email"
                    id="femail"
                    placeholder="example@gmail.com"
                    required>
                    <span class="req">*</span>
                </td>
            </tr>

            <tr>
                <th><label for="fphone">Phone</label></th>
                <td>
                    <input type="tel" name="phone"
                    id="fphone"
                    pattern="[0-9]{10}"
                    placeholder="10 digit number"
                    required>
                    <span class="req">*</span>
                </td>
            </tr>

            <tr>
                <th><label for="fbday">Date of Birth</label></th>
                <td>
                    <input type="date" name="bday" id="fbday">
                </td>
            </tr>

            <tr>
                <th colspan="2" class="heading">
                    <hr>
                    Volunteer Details
                    <hr>
                </th>
            </tr>

            <tr>
                <th><label for="activity">Activity</label></th>
                <td>
                    <select name="activity" id="activity" required>
                        <option value="">Choose Activity</option>
                        <option value="Tree Plantation">Tree Plantation</option>
                        <option value="Blood Donation Camp">Blood Donation Camp</option>
                        <option value="Teaching Children">Teaching Children</option>
                        <option value="Clean-up Drive">Clean-up Drive</option>
                    </select>
                    <span class="req">*</span>
                </td>
            </tr>

            <tr>
                <th><label for="days">Availability</label></th>
                <td>
                    <select name="days" id="days" required>
                        <option value="">Choose Availability</option>
                        <option value="Weekdays">Weekdays</option>
                        <option value="Weekends">Weekends</option>
                        <option value="Both">Both</option>
                    </select>
                    <span class="req">*</span>
                </td>
            </tr>

            <tr>
                <th colspan="2" class="buttons">
                    <input type="submit" value="Submit">
                    <input type="reset" value="Reset">
                </th>
            </tr>

        </table>

    </form>

<?php
}
?>

</body>
</html>