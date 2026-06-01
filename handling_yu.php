<!DOCTYPE html>
<html>
<head>
    <title>Student Profile Form</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f6f9;
            color: #222222;
            margin: 0;
            padding: 30px 20px;
        }
        .portal-card {
            max-width: 600px;
            margin: 0 auto;
            background: #ffffff;
            border-top: 5px solid #800000; /* Academic Maroon Accent */
            border-left: 1px solid #d1d5db;
            border-right: 1px solid #d1d5db;
            border-bottom: 1px solid #d1d5db;
            box-shadow: 0 2px 4px rgba(0,0,0,0.06);
        }
        .portal-header {
            background-color: #f8fafc;
            padding: 18px 24px;
            border-bottom: 2px solid #e2e8f0;
        }
        .portal-header h1 {
            margin: 0;
            font-size: 18px;
            color: #800000;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .portal-body {
            padding: 24px;
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-group label {
            display: block;
            font-size: 13px;
            font-weight: bold;
            color: #475569;
            margin-bottom: 6px;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }
        input[type="text"], select, textarea {
            width: 100%;
            padding: 8px 10px;
            font-size: 14px;
            border: 1px solid #94a3b8;
            border-radius: 3px;
            background-color: #ffffff;
            box-sizing: border-box;
        }
        input[type="text"]:focus, select:focus, textarea:focus {
            outline: none;
            border-color: #2563eb;
            box-shadow: 0 0 0 2px rgba(37, 99, 235, 0.1);
        }
        .options-container {
            display: flex;
            flex-direction: column;
            gap: 8px;
            padding-top: 4px;
        }
        .options-container label {
            display: inline-flex;
            align-items: center;
            font-weight: normal;
            font-size: 14px;
            color: #000000;
            text-transform: none;
            cursor: pointer;
        }
        .options-container input {
            margin: 0 8px 0 0;
            width: 15px;
            height: 15px;
        }
        .portal-footer {
            background-color: #f8fafc;
            border-top: 1px solid #e2e8f0;
            padding: 14px 24px;
            text-align: right;
        }
        input[type="submit"] {
            background-color: #800000;
            color: #ffffff;
            border: 1px solid #600000;
            padding: 8px 20px;
            font-size: 13px;
            font-weight: bold;
            text-transform: uppercase;
            border-radius: 3px;
            cursor: pointer;
        }
        input[type="submit"]:hover {
            background-color: #600000;
        }
    </style>
</head>
<body>

<div class="portal-card">
    <div class="portal-header">
        <h1>Student Profile Form</h1>
    </div>
    
    <form method="POST" action="collectingFormProcess.php">
        <div class="portal-body">
            
            <div class="form-group">
                <label for="name">Student Name:</label>
                <input type="text" id="name" name="name" required>
            </div>

            <div class="form-group">
                <label>Gender:</label>
                <div class="options-container">
                    <label for="male">
                        <input type="radio" id="male" name="gender" value="Male" required>Male
                    </label>
                    <label for="female">
                        <input type="radio" id="female" name="gender" value="Female">Female
                    </label>
                </div>
            </div>

            <div class="form-group">
                <label for="yearLevel">Year Level:</label>
                <select id="yearLevel" name="yearLevel">
                    <option value="1st Year">1st Year</option>
                    <option value="2nd Year">2nd Year</option>
                    <option value="3rd Year">3rd Year</option>
                    <option value="4th Year">4th Year</option>
                </select>
            </div>

            <div class="form-group">
                <label>Programming Skills:</label>
                <div class="options-container">
                    <label for="html">
                        <input type="checkbox" id="html" name="skills[]" value="HTML">HTML
                    </label>
                    <label for="css">
                        <input type="checkbox" id="css" name="skills[]" value="CSS">CSS
                    </label>
                    <label for="php">
                        <input type="checkbox" id="php" name="skills[]" value="PHP">PHP
                    </label>
                    <label for="javascript">
                        <input type="checkbox" id="javascript" name="skills[]" value="JavaScript">JavaScript
                    </label>
                </div>
            </div>

            <div class="form-group">
                <label for="comments">Comments:</label>
                <textarea id="comments" name="comments" rows="5" cols="40"></textarea>
            </div>

        </div>

        <div class="portal-footer">
            <input type="submit" name="submit" value="Submit">
        </div>
    </form>
</div>

</body>
</html>
