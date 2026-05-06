<?php
function sendStudentIdRecoveryEmail($emailTo, $studentId) {
    $subject = "Your Student ID - Alumni System";

    $htmlMessage = '
    <!DOCTYPE html>
    <html lang="en">
    <head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <title>Your Student ID - Alumni System</title>
    </head>
    <body style="margin:0; padding:0; background-color:#f4f6f8; font-family:Arial, Helvetica, sans-serif; color:#1f2937;">
      
      <table width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color:#f4f6f8; margin:0; padding:30px 0;">
        <tr>
          <td align="center">
            
            <table width="100%" cellpadding="0" cellspacing="0" border="0" style="max-width:650px; background:#ffffff; border-radius:14px; overflow:hidden; box-shadow:0 8px 24px rgba(0,0,0,0.08);">
              
              <tr>
                <td style="background:linear-gradient(135deg, #175515, #038014); padding:28px 24px; text-align:center;">
                  <img src="https://alumnicapstone.com/images/bpcmal.png" alt="BPC Logo" style="width:80px; height:80px; object-fit:contain; display:block; margin:0 auto 14px;">
                  <div style="font-size:13px; letter-spacing:2px; color:#dff3e1; margin-bottom:6px;">WELCOME TO</div>
                  <div style="font-size:24px; font-weight:700; color:#ffffff; line-height:1.3;">Bulacan Polytechnic College</div>
                  <div style="font-size:13px; color:#e8f5e9; margin-top:6px;">Alumni Information and Graduation Data Monitoring System</div>
                </td>
              </tr>

              <tr>
                <td style="padding:32px 28px 20px 28px;">
                  <h2 style="margin:0 0 14px 0; font-size:24px; color:#175515;">Student ID Recovery</h2>

                  <p style="margin:0 0 16px 0; font-size:15px; line-height:1.7; color:#374151;">
                    Hello Alumni,
                  </p>

                  <p style="margin:0 0 18px 0; font-size:15px; line-height:1.7; color:#374151;">
                    Your identity has been verified successfully. Your Student ID is shown below.
                  </p>

                  <table width="100%" cellpadding="0" cellspacing="0" border="0" style="background:#f8faf8; border:1px solid #d8e8d8; border-radius:12px; margin:0 0 20px 0;">
                    <tr>
                      <td style="padding:22px 18px; text-align:center;">
                        <div style="font-size:12px; color:#175515; font-weight:700; text-transform:uppercase; letter-spacing:1px; margin-bottom:8px;">Student ID</div>
                        <div style="font-size:28px; color:#111827; font-weight:800; letter-spacing:2px;">' . htmlspecialchars($studentId) . '</div>
                      </td>
                    </tr>
                  </table>

                  <div style="text-align:center; margin:24px 0;">
                    <a href="https://alumnicapstone.com/" style="display:inline-block; background:#175515; color:#ffffff; text-decoration:none; font-size:15px; font-weight:700; padding:13px 24px; border-radius:10px;">
                      Go to Alumni System
                    </a>
                  </div>

                  <p style="margin:0 0 14px 0; font-size:14px; line-height:1.7; color:#4b5563;">
                    You may now use this Student ID to recover your alumni account.
                  </p>

                  <p style="margin:0; font-size:14px; line-height:1.7; color:#4b5563;">
                    Thank you.
                  </p>
                </td>
              </tr>

              <tr>
                <td style="background:#f1f5f1; padding:18px 24px; text-align:center; border-top:1px solid #e5e7eb;">
                  <div style="font-size:12px; color:#6b7280; line-height:1.6;">
                    This is an automated message from the Alumni Information and Graduation Data Monitoring System.<br>
                    Please do not reply to this email.
                  </div>
                </td>
              </tr>

            </table>
            
          </td>
        </tr>
      </table>

    </body>
    </html>';

    $headers  = "MIME-Version: 1.0\r\n";
    $headers .= "Content-type:text/html;charset=UTF-8\r\n";
    $headers .= "From: no-reply@alumnicapstone.com\r\n";
    $headers .= "Reply-To: no-reply@alumnicapstone.com\r\n";

    return @mail($emailTo, $subject, $htmlMessage, $headers);
}
?>