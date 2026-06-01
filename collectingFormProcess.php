<?php
if(isset($_POST['submit']))
{
    $name = $_POST['name'];
    $gender = $_POST['gender'];
    $yearLevel = $_POST['yearLevel'];
    $comments = $_POST['comments'];
    
    if(isset($_POST['skills']))
    {
        $skills = implode(", ", $_POST['skills']);
    }
    else
    {
        $skills = "No skills selected";
    }
    
    echo "<!DOCTYPE html>
    <html>
    <head>
        <title>Academic Portal - Submission</title>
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
                border-top: 5px solid #800000;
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
            .portal-header h2 {
                margin: 0;
                font-size: 18px;
                color: #800000;
                text-transform: uppercase;
                letter-spacing: 0.5px;
            }
            .portal-body {
                padding: 24px;
            }
            .info-table {
                width: 100%;
                border-collapse: collapse;
                margin-bottom: 15px;
            }
            .info-table td {
                padding: 12px;
                font-size: 14px;
                border-bottom: 1px solid #e2e8f0;
            }
            .info-table td strong {
                color: #475569;
                text-transform: uppercase;
                font-size: 12px;
                letter-spacing: 0.3px;
            }
            .comment-box {
                background-color: #f8fafc;
                border: 1px solid #cbd5e1;
                padding: 10px;
                font-family: inherit;
                white-space: pre-wrap;
                margin-top: 4px;
                border-radius: 3px;
            }
            .portal-footer {
                background-color: #f8fafc;
                border-top: 1px solid #e2e8f0;
                padding: 14px 24px;
            }
            .back-link {
                font-size: 13px;
                color: #800000;
                text-decoration: none;
                font-weight: bold;
            }
            .back-link:hover {
                text-decoration: underline;
            }
        </style>
    </head>
    <body>
        <div class='portal-card'>
            <div class='portal-header'>
                <h2>Submitted Information</h2>
            </div>
            <div class='portal-body'>
                <table class='info-table'>
                    <tr>
                        <td style='width: 30%;'><strong>Name:</strong></td>
                        <td>" . $name . "</td>
                    </tr>
                    <tr>
                        <td><strong>Gender:</strong></td>
                        <td>" . $gender . "</td>
                    </tr>
                    <tr>
                        <td><strong>Year Level:</strong></td>
                        <td>" . $yearLevel . "</td>
                    </tr>
                    <tr>
                        <td><strong>Skills:</strong></td>
                        <td>" . $skills . "</td>
                    </tr>
                    <tr>
                        <td style='vertical-align: top;'><strong>Comments:</strong></td>
                        <td><div class='comment-box'>" . $comments . "</div></td>
                    </tr>
                </table>
            </div>
            <div class='portal-footer'>
                <a href='collectingForm.php' class='back-link'>&larr; Return to Form</a>
            </div>
        </div>
    </body>
    </html>";
}
?>