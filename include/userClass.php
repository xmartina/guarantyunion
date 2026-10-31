<?php
if (!defined('INCLUDE_PATH')) {
    define('INCLUDE_PATH', __DIR__ . '/');
}
require INCLUDE_PATH . 'vendor/autoload.php';
use PHPMailer\PHPMailer\PHPMailer;
require_once INCLUDE_PATH . 'config.php';
require_once INCLUDE_PATH . 'smtp.php';

class USER{
    private $conn;

    public function add_transaction($data){
        $amount = $data['amount'];
        $acct_id = $data['acct_id'];
        $image = $data['image'];
        $wallet_address = $data['wallet_address'];
        $crypto_id = $data['crypto_id'];

        $this->conn->prepare("INSERT INTO deposit (amount,user_id,image,wallet_address,crypto_id)VALUES('$amount','$acct_id','$image','$wallet_address','$crypto_id') ");

        return $this->conn->lastInsertId();
    }
}



//TITLE NAME
class pageTitle{
    public $dashboard = 'Dashboard';
    public function getDashboard(){
        return $this->dashboard;
    }
}

class emailMessage{
    public function BankWithdrawMsg($currency, $full_name, $amount, $bankname, $account_number,$routineno,$acctname, $APP_NAME){
        return "<!DOCTYPE html>
<html>

<head>
    <title></title>
    <meta http-equiv='Content-Type' content='text/html; charset=utf-8' />
    <meta name='viewport' content='width=device-width, initial-scale=1'>
    <meta http-equiv='X-UA-Compatible' content='IE=edge' />
    <style type='text/css'>
        @media screen {
            @font-face {
                font-family: 'Lato';
                font-style: normal;
                font-weight: 400;
                src: local('Lato Regular'), local('Lato-Regular'), url(https://fonts.gstatic.com/s/lato/v11/qIIYRU-oROkIk8vfvxw6QvesZW2xOQ-xsNqO47m55DA.woff) format('woff');
            }

            @font-face {
                font-family: 'Lato';
                font-style: normal;
                font-weight: 700;
                src: local('Lato Bold'), local('Lato-Bold'), url(https://fonts.gstatic.com/s/lato/v11/qdgUG4U09HnJwhYI-uK18wLUuEpTyoUstqEm5AMlJo4.woff) format('woff');
            }

            @font-face {
                font-family: 'Lato';
                font-style: italic;
                font-weight: 400;
                src: local('Lato Italic'), local('Lato-Italic'), url(https://fonts.gstatic.com/s/lato/v11/RYyZNoeFgb0l7W3Vu1aSWOvvDin1pK8aKteLpeZ5c0A.woff) format('woff');
            }

            @font-face {
                font-family: 'Lato';
                font-style: italic;
                font-weight: 700;
                src: local('Lato Bold Italic'), local('Lato-BoldItalic'), url(https://fonts.gstatic.com/s/lato/v11/HkF_qI1x_noxlxhrhMQYELO3LdcAZYWl9Si6vvxL-qU.woff) format('woff');
            }
        }

        /* CLIENT-SPECIFIC STYLES */
        body,
        table,
        td,
        a {
            -webkit-text-size-adjust: 100%;
            -ms-text-size-adjust: 100%;
        }

        table,
        td {
            mso-table-lspace: 0pt;
            mso-table-rspace: 0pt;
        }

        img {
            -ms-interpolation-mode: bicubic;
        }

        /* RESET STYLES */
        img {
            border: 0;
            height: auto;
            line-height: 100%;
            outline: none;
            text-decoration: none;
        }

        table {
            border-collapse: collapse !important;
        }

        body {
            height: 100% !important;
            margin: 0 !important;
            padding: 0 !important;
            width: 100% !important;
        }

        /* iOS BLUE LINKS */
        a[x-apple-data-detectors] {
            color: inherit !important;
            text-decoration: none !important;
            font-size: inherit !important;
            font-family: inherit !important;
            font-weight: inherit !important;
            line-height: inherit !important;
        }

        /* MOBILE STYLES */
        @media screen and (max-width:600px) {
            h1 {
                font-size: 32px !important;
                line-height: 32px !important;
            }
        }

        /* ANDROID CENTER FIX */
        div[style*='margin: 16px 0;'] {
            margin: 0 !important;
        }
    </style>
</head>

<body style='background-color: #f4f4f4; margin: 0 !important; padding: 0 !important;'>
    <!-- HIDDEN PREHEADER TEXT -->
    <table border='0' cellpadding='0' cellspacing='0' width='100%'>
        <!-- LOGO -->
        <tr>
            <td bgcolor='#FFA73B' align='center'>
                <table border='0' cellpadding='0' cellspacing='0' width='100%' style='max-width: 600px;'>
                    <tr>
                        <td align='center' valign='top' style='padding: 40px 10px 40px 10px;'> </td>
                    </tr>
                </table>
            </td>
        </tr>
        <tr>
            <td bgcolor='#FFA73B' align='center' style='padding: 0px 10px 0px 10px;'>
                <table border='0' cellpadding='0' cellspacing='0' width='100%' style='max-width: 600px;'>
                    <tr>
                        <td bgcolor='#ffffff' align='center' valign='top' style='padding: 40px 20px 20px 20px; border-radius: 4px 4px 0px 0px; color: #111111; font-family: 'Lato', Helvetica, Arial, sans-serif; font-size: 48px; font-weight: 400; letter-spacing: 4px; line-height: 48px;'>
                            <img src='./assets/settings/logo.png' width='125' height='120' style='display: block; border: 0px;' />
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
        <tr>
            <td bgcolor='#f4f4f4' align='center' style='padding: 0px 15px 0px 15px;'>
                <table border='0' cellpadding='0' cellspacing='0' width='100%' style='max-width: 600px;'>
                    <tr>
                        <td bgcolor='#ffffff' align='center' style='padding: 20px 30px 40px 30px; color: #666666; font-family: 'Lato', Helvetica, Arial, sans-serif; font-size: 18px; font-weight: 400; line-height: 25px;'>
                            <p style='margin: 0;'>Dear $full_name Your Withdrawal of $currency$amount in your account in been processed.</p>
                        </td>
                    </tr>
                    <tr>
                        <td bgcolor='#ffffff' align='' style='padding: 0px 15px 0px 15px;'>
                            <table width='100%' border='2' cellspacing='5' cellpadding='5' >
                                <tr>
                                    <td bgcolor='#ffffff' align='' >Amount</td>
                                    <td bgcolor='#ffffff' align='' >$currency$amount</td>
                                </tr>
                                <tr>
                                    <td bgcolor='#ffffff' align='' >Bank Name</td>
                                    <td bgcolor='#ffffff' align='' >$bankname</td>
                                </tr>
                                <tr>
                                    <td bgcolor='#ffffff' align='' >Account No</td>
                                    <td bgcolor='#ffffff' align='' >$account_number</td>
                                </tr>
                                <tr>
                                <td bgcolor='#ffffff' align='' >Routine No</td>
                                <td bgcolor='#ffffff' align='' >$routineno</td>
                            </tr>
                            <tr>
                            <td bgcolor='#ffffff' align='' >Account Name</td>
                            <td bgcolor='#ffffff' align='' >$acctname</td>
                        </tr>

                                <tr>
                                    <td bgcolor='#ffffff' align='' >Status</td>
                                    <td bgcolor='#ffffff' align='' >Processing</td>
                                </tr>
                            </table>
                        </td>
                    </tr> <!-- COPY -->
              
                
                    <tr>
                        <td bgcolor='#ffffff' align='center' style='padding: 0px 30px 20px 30px; color: #666666; font-family: 'Lato', Helvetica, Arial, sans-serif; font-size: 18px; font-weight: 400; line-height: 25px;'>
                            <p style='margin: 0;'>If you have any questions, just reply to this email—we're always happy to help out.</p>
                        </td>
                    </tr>
                    <tr>
                        <td bgcolor='#ffffff' align='center' style='padding: 0px 30px 40px 30px; border-radius: 0px 0px 4px 4px; color: #666666; font-family: 'Lato', Helvetica, Arial, sans-serif; font-size: 18px; font-weight: 400; line-height: 25px;'>
                            <p style='margin: 0;'>Cheers,<br>$APP_NAME</p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
        <tr>
            <td bgcolor='#f4f4f4' align='center' style='padding: 30px 10px 0px 10px;'>
                <table border='0' cellpadding='0' cellspacing='0' width='100%' style='max-width: 600px;'>
                    <tr>
                        <td bgcolor='#FFECD1' align='center' style='padding: 30px 30px 30px 30px; border-radius: 4px 4px 4px 4px; color: #666666; font-family: 'Lato', Helvetica, Arial, sans-serif; font-size: 18px; font-weight: 400; line-height: 25px;'>
                            <h2 style='font-size: 20px; font-weight: 400; color: #111111; margin: 0;'>Need more help?</h2>
                            <p style='margin: 0;'><a href='#' target='_blank' style='color: #FFA73B;'>We&rsquo;re here to help you out</a></p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
        <tr>
            <td bgcolor='#f4f4f4' align='center' style='padding: 0px 10px 0px 10px;'>
                <table border='0' cellpadding='0' cellspacing='0' width='100%' style='max-width: 600px;'>
                    <tr>
                        <td bgcolor='#f4f4f4' align='left' style='padding: 0px 30px 30px 30px; color: #666666; font-family: 'Lato', Helvetica, Arial, sans-serif; font-size: 14px; font-weight: 400; line-height: 18px;'> <br>
                            <p style='margin: 0;'>If these emails get annoying, please feel free to <a href='#' target='_blank' style='color: #111111; font-weight: 700;'>unsubscribe</a>.</p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>

</html>";

    }

    public function CardGenMsg($full_name, $card_name,$card_number,$card_expiration,$card_security,$APP_NAME){
        return "<!DOCTYPE html>
<html>

<head>
    <title>Virtual Card Generated</title>
    <meta http-equiv='Content-Type' content='text/html; charset=utf-8' />
    <meta name='viewport' content='width=device-width, initial-scale=1'>
    <meta http-equiv='X-UA-Compatible' content='IE=edge' />
    <style type='text/css'>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');
        
        body, table, td, a {
            -webkit-text-size-adjust: 100%;
            -ms-text-size-adjust: 100%;
            font-family: 'Inter', Helvetica, Arial, sans-serif;
        }

        table, td {
            mso-table-lspace: 0pt;
            mso-table-rspace: 0pt;
        }

        img {
            -ms-interpolation-mode: bicubic;
            border: 0;
            height: auto;
            line-height: 100%;
            outline: none;
            text-decoration: none;
        }

        table {
            border-collapse: collapse !important;
        }

        body {
            height: 100% !important;
            margin: 0 !important;
            padding: 0 !important;
            width: 100% !important;
            background-color: #f5f7fa;
        }

        a[x-apple-data-detectors] {
            color: inherit !important;
            text-decoration: none !important;
            font-size: inherit !important;
            font-family: inherit !important;
            font-weight: inherit !important;
            line-height: inherit !important;
        }

        @media screen and (max-width:600px) {
            h1 {
                font-size: 24px !important;
                line-height: 32px !important;
            }
            
            .card-display {
                width: 100% !important;
            }
        }

        div[style*='margin: 16px 0;'] {
            margin: 0 !important;
        }
    </style>
</head>

<body style='background-color: #f5f7fa; margin: 0 !important; padding: 0 !important;'>
    <table border='0' cellpadding='0' cellspacing='0' width='100%'>
        <!-- HEADER -->
        <tr>
            <td bgcolor='#104042' align='center'>
                <table border='0' cellpadding='0' cellspacing='0' width='100%' style='max-width: 600px;'>
                    <tr>
                        <td align='center' valign='top' style='padding: 40px 10px 40px 10px;'>
                            <h1 style='font-size: 28px; font-weight: 700; margin: 0; color: #ffffff;'>$APP_NAME</h1>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
        <!-- HERO SECTION -->
        <tr>
            <td bgcolor='#104042' align='center' style='padding: 0px 10px 0px 10px;'>
                <table border='0' cellpadding='0' cellspacing='0' width='100%' style='max-width: 600px;'>
                    <tr>
                        <td bgcolor='#ffffff' align='center' valign='top' style='padding: 40px 20px 20px 20px; border-radius: 8px 8px 0px 0px; color: #104042;'>
                            <h1 style='font-size: 24px; font-weight: 600; margin: 0;'>Virtual Card Generated</h1>
                            <div style='margin: 20px 0 0 0; font-size: 16px; line-height: 24px;'>Your card request has been processed successfully</div>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
        <!-- CARD DISPLAY -->
        <tr>
            <td bgcolor='#f5f7fa' align='center' style='padding: 0px 10px 0px 10px;'>
                <table border='0' cellpadding='0' cellspacing='0' width='100%' style='max-width: 600px;'>
                    <tr>
                        <td bgcolor='#ffffff' align='center' style='padding: 20px 30px 0px 30px; color: #666666;'>
                            <!-- VIRTUAL CARD DISPLAY -->
                            <div class='card-display' style='background: linear-gradient(135deg, #104042 0%, #0a2a2b 100%); border-radius: 16px; padding: 25px; color: #fff; position: relative; overflow: hidden; box-shadow: 0 10px 20px rgba(16, 64, 66, 0.2); margin-bottom: 30px; width: 85%; text-align: left;'>
                                <div style='position: absolute; right: 25px; top: 25px; font-size: 24px; color: #FFD200;'>
                                    &#9741;
                                </div>
                                <div style='font-size: 14px; text-transform: uppercase; letter-spacing: 2px; margin-bottom: 10px; font-weight: 500;'>Virtual Debit Card</div>
                                <div style='font-size: 22px; letter-spacing: 2px; margin-bottom: 20px; font-weight: 600;'>$card_number</div>
                                <div style='display: flex; justify-content: space-between;'>
                                    <div style='display: flex; flex-direction: column;'>
                                        <div style='font-size: 10px; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 5px; opacity: 0.7;'>Card Holder</div>
                                        <div style='font-size: 16px; font-weight: 500;'>$card_name</div>
                                    </div>
                                    <div style='display: flex; flex-direction: column;'>
                                        <div style='font-size: 10px; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 5px; opacity: 0.7;'>Expires</div>
                                        <div style='font-size: 16px; font-weight: 500;'>$card_expiration</div>
                                    </div>
                                </div>
                                <div style='position: absolute; bottom: 25px; right: 25px; font-size: 24px; font-weight: 700; color: #afff1a;'>VISA</div>
                            </div>
                        </td>
                    </tr>
                    <!-- CARD DETAILS -->
                    <tr>
                        <td bgcolor='#ffffff' align='center' style='padding: 0px 30px 20px 30px; color: #666666;'>
                            <table width='100%' style='border: 1px solid rgba(16, 64, 66, 0.1); border-radius: 8px; margin-top: 20px;'>
                                <tr>
                                    <td style='padding: 15px; border-bottom: 1px solid rgba(16, 64, 66, 0.05); color: #104042; font-weight: 600; width: 40%;'>Card Holder</td>
                                    <td style='padding: 15px; border-bottom: 1px solid rgba(16, 64, 66, 0.05); color: #333333;'>$card_name</td>
                                </tr>
                                <tr>
                                    <td style='padding: 15px; border-bottom: 1px solid rgba(16, 64, 66, 0.05); color: #104042; font-weight: 600;'>Card Number</td>
                                    <td style='padding: 15px; border-bottom: 1px solid rgba(16, 64, 66, 0.05); color: #333333;'>$card_number</td>
                                </tr>
                                <tr>
                                    <td style='padding: 15px; border-bottom: 1px solid rgba(16, 64, 66, 0.05); color: #104042; font-weight: 600;'>Expiration Date</td>
                                    <td style='padding: 15px; border-bottom: 1px solid rgba(16, 64, 66, 0.05); color: #333333;'>$card_expiration</td>
                                </tr>
                                <tr>
                                    <td style='padding: 15px; border-bottom: 1px solid rgba(16, 64, 66, 0.05); color: #104042; font-weight: 600;'>CVC Number</td>
                                    <td style='padding: 15px; border-bottom: 1px solid rgba(16, 64, 66, 0.05); color: #333333;'>XXX</td>
                                </tr>
                                <tr>
                                    <td style='padding: 15px; color: #104042; font-weight: 600;'>Status</td>
                                    <td style='padding: 15px; color: #333333;'>
                                        <span style='background-color: rgba(175, 255, 26, 0.2); color: #104042; padding: 5px 10px; border-radius: 20px; font-size: 12px; font-weight: 500;'>Processing</span>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    <!-- MESSAGE -->
                    <tr>
                        <td bgcolor='#ffffff' align='center' style='padding: 0px 30px 20px 30px; color: #666666;'>
                            <p style='margin: 30px 0 0 0; font-size: 16px; line-height: 24px;'>Dear $full_name,</p>
                            <p style='margin: 15px 0; font-size: 16px; line-height: 24px;'>Your virtual card has been successfully generated and is now being processed. You can use this card for online purchases and transactions once it's activated.</p>
                            <p style='margin: 15px 0; font-size: 16px; line-height: 24px;'>If you have any questions or need assistance, please contact our support team.</p>
                        </td>
                    </tr>
                    <!-- BUTTON -->
                    <tr>
                        <td bgcolor='#ffffff' align='center' style='padding: 0px 30px 40px 30px;'>
                            <table border='0' cellspacing='0' cellpadding='0'>
                                <tr>
                                    <td align='center' style='border-radius: 8px;' bgcolor='#104042'>
                                        <a href='#' target='_blank' style='font-size: 16px; font-weight: 600; color: #ffffff; text-decoration: none; border-radius: 8px; padding: 12px 25px; display: inline-block;'>View Card Details</a>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
                    <!-- FOOTER -->
                    <tr>
                        <td bgcolor='#ffffff' align='center' style='padding: 0px 30px 40px 30px; border-radius: 0px 0px 8px 8px; color: #666666;'>
                            <p style='margin: 0; font-size: 14px; line-height: 20px;'>Best Regards,<br>$APP_NAME Team</p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
        <!-- SUPPORT SECTION -->
        <tr>
            <td bgcolor='#f5f7fa' align='center' style='padding: 30px 10px 0px 10px;'>
                <table border='0' cellpadding='0' cellspacing='0' width='100%' style='max-width: 600px;'>
                    <tr>
                        <td bgcolor='#afff1a' align='center' style='padding: 30px 30px 30px 30px; border-radius: 8px; color: #104042;'>
                            <h2 style='font-size: 20px; font-weight: 600; margin: 0;'>Need Assistance?</h2>
                            <p style='margin: 10px 0 0 0; font-size: 16px;'>Our support team is here to help</p>
                            <table border='0' cellspacing='0' cellpadding='0' style='margin-top: 20px;'>
                                <tr>
                                    <td align='center' style='border-radius: 8px;' bgcolor='#104042'>
                                        <a href='#' target='_blank' style='font-size: 16px; font-weight: 600; color: #ffffff; text-decoration: none; border-radius: 8px; padding: 12px 25px; display: inline-block;'>Contact Support</a>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
                </table>
            </td>
        </tr>
        <!-- DISCLAIMER -->
        <tr>
            <td bgcolor='#f5f7fa' align='center' style='padding: 30px 10px 30px 10px;'>
                <table border='0' cellpadding='0' cellspacing='0' width='100%' style='max-width: 600px;'>
                    <tr>
                        <td bgcolor='#f5f7fa' align='center' style='padding: 0px 0px 0px 0px; color: #666666;'>
                            <p style='margin: 0; font-size: 12px; line-height: 18px;'>This is an automated email. Please do not reply to this message.</p>
                            <p style='margin: 10px 0 0 0; font-size: 12px; line-height: 18px;'>© 2023 $APP_NAME. All Rights Reserved.</p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>

</html>";
    }

    public function CardMsg($full_name, $card_number,$APP_NAME){
        return "<!DOCTYPE html>
<html>

<head>
    <title>Card Update Notification</title>
    <meta http-equiv='Content-Type' content='text/html; charset=utf-8' />
    <meta name='viewport' content='width=device-width, initial-scale=1'>
    <meta http-equiv='X-UA-Compatible' content='IE=edge' />
    <style type='text/css'>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');
        
        body, table, td, a {
            -webkit-text-size-adjust: 100%;
            -ms-text-size-adjust: 100%;
            font-family: 'Inter', Helvetica, Arial, sans-serif;
        }

        table, td {
            mso-table-lspace: 0pt;
            mso-table-rspace: 0pt;
        }

        img {
            -ms-interpolation-mode: bicubic;
            border: 0;
            height: auto;
            line-height: 100%;
            outline: none;
            text-decoration: none;
        }

        table {
            border-collapse: collapse !important;
        }

        body {
            height: 100% !important;
            margin: 0 !important;
            padding: 0 !important;
            width: 100% !important;
            background-color: #f5f7fa;
        }

        a[x-apple-data-detectors] {
            color: inherit !important;
            text-decoration: none !important;
            font-size: inherit !important;
            font-family: inherit !important;
            font-weight: inherit !important;
            line-height: inherit !important;
        }

        a {
            color: #104042;
            text-decoration: none;
            font-weight: 600;
        }
        
        a:hover {
            text-decoration: underline;
        }

        @media screen and (max-width:600px) {
            h1 {
                font-size: 24px !important;
                line-height: 32px !important;
            }
            
            .card-display {
                width: 100% !important;
            }
            
            .mobile-padding {
                padding-left: 15px !important;
                padding-right: 15px !important;
            }
        }

        div[style*='margin: 16px 0;'] {
            margin: 0 !important;
        }
    </style>
</head>

<body style='background-color: #f5f7fa; margin: 0 !important; padding: 0 !important;'>
    <table border='0' cellpadding='0' cellspacing='0' width='100%'>
        <!-- HEADER -->
        <tr>
            <td bgcolor='#104042' align='center'>
                <table border='0' cellpadding='0' cellspacing='0' width='100%' style='max-width: 600px;'>
                    <tr>
                        <td align='center' valign='top' style='padding: 40px 10px 40px 10px;'>
                            <h1 style='font-size: 28px; font-weight: 700; margin: 0; color: #ffffff;'>$APP_NAME</h1>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
        
        <!-- HERO SECTION -->
        <tr>
            <td bgcolor='#104042' align='center' style='padding: 0px 10px 0px 10px;'>
                <table border='0' cellpadding='0' cellspacing='0' width='100%' style='max-width: 600px;'>
                    <tr>
                        <td bgcolor='#ffffff' align='center' valign='top' style='padding: 40px 20px 20px 20px; border-radius: 8px 8px 0px 0px; color: #104042;'>
                            <table width='100%' border='0' cellspacing='0' cellpadding='0'>
                                <tr>
                                    <td align='center'>
                                        <img src='https://img.icons8.com/fluency/96/null/bank-card-front-side.png' width='80' style='display: block; margin: 0 auto 20px auto;'>
                                        <h1 style='font-size: 24px; font-weight: 600; margin: 0;'>Card Update Notification</h1>
                                        <div style='margin: 20px 0 0 0; font-size: 16px; line-height: 24px;'>Important changes have been made to your card</div>
                        </td>
                    </tr>
                </table>
            </td>
                    </tr>
                </table>
            </td>
        </tr>
        
        <!-- CARD DISPLAY -->
        <tr>
            <td bgcolor='#f5f7fa' align='center' style='padding: 0px 10px 0px 10px;'>
                <table border='0' cellpadding='0' cellspacing='0' width='100%' style='max-width: 600px;'>
                    <tr>
                        <td bgcolor='#ffffff' align='center' style='padding: 20px 30px 0px 30px; color: #666666;'>
                            <!-- VIRTUAL CARD DISPLAY -->
                            <div class='card-display' style='background: linear-gradient(135deg, #104042 0%, #0a2a2b 100%); border-radius: 16px; padding: 25px; color: #fff; position: relative; overflow: hidden; box-shadow: 0 10px 20px rgba(16, 64, 66, 0.2); margin-bottom: 30px; width: 85%; text-align: left;'>
                                <div style='position: absolute; right: 25px; top: 25px; font-size: 24px; color: #FFD200;'>
                                    &#9741;
                                </div>
                                <div style='font-size: 14px; text-transform: uppercase; letter-spacing: 2px; margin-bottom: 10px; font-weight: 500;'>Bank Card</div>
                                <div style='font-size: 22px; letter-spacing: 2px; margin-bottom: 20px; font-weight: 600;'>$card_number</div>
                                <div style='display: flex; justify-content: space-between;'>
                                    <div style='display: flex; flex-direction: column;'>
                                        <div style='font-size: 10px; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 5px; opacity: 0.7;'>Card Holder</div>
                                        <div style='font-size: 16px; font-weight: 500;'>$full_name</div>
                                    </div>
                                    <div style='display: flex; flex-direction: column;'>
                                        <div style='font-size: 10px; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 5px; opacity: 0.7;'>Status</div>
                                        <div style='font-size: 16px; font-weight: 500;'>
                                            <span style='background-color: rgba(175, 255, 26, 0.3); color: #ffffff; padding: 3px 8px; border-radius: 20px; font-size: 12px; font-weight: 500;'>UPDATED</span>
                                        </div>
                                    </div>
                                </div>
                                <div style='position: absolute; bottom: 25px; right: 25px; font-size: 24px; font-weight: 700; color: #afff1a;'>VISA</div>
                            </div>
                        </td>
                    </tr>
                    
                    <!-- MESSAGE -->
                    <tr>
                        <td bgcolor='#ffffff' align='left' class='mobile-padding' style='padding: 0px 30px 20px 30px; color: #666666;'>
                            <p style='margin: 30px 0 0 0; font-size: 16px; line-height: 24px;'>Dear <strong style='color: #104042;'>$full_name</strong>,</p>
                            <p style='margin: 15px 0; font-size: 16px; line-height: 24px;'>We're writing to inform you that changes have been made to your card ending in <strong style='color: #104042;'>$card_number</strong>. This notification is part of our commitment to keeping you informed about any activity related to your account.</p>
                            <p style='margin: 15px 0; font-size: 16px; line-height: 24px;'>If you did not authorize these changes, please contact our customer support team immediately.</p>
                        </td>
                                </tr>
                                
                    <!-- SECURITY NOTICE -->
                    <tr>
                        <td bgcolor='#ffffff' align='center' style='padding: 0px 30px 20px 30px;'>
                            <table width='100%' border='0' cellspacing='0' cellpadding='0'>
                                <tr>
                                    <td bgcolor='rgba(255, 210, 0, 0.1)' align='center' style='padding: 20px; border-radius: 8px; border-left: 4px solid #FFD200;'>
                                        <div style='font-size: 16px; color: #104042; text-align: left;'>
                                            <strong>Security Reminder:</strong> Never share your card details, PIN, or online banking credentials with anyone. $APP_NAME will never ask for your full card details or PIN via email.
                                        </div>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    
                    <!-- ACTIONS -->
                    <tr>
                        <td bgcolor='#ffffff' align='center' style='padding: 0px 30px 40px 30px;'>
                            <table border='0' cellspacing='0' cellpadding='0' style='width: 100%;'>
                                <tr>
                                    <td align='center' style='border-radius: 8px;' bgcolor='#104042'>
                                        <a href='#' target='_blank' style='font-size: 16px; font-weight: 600; color: #ffffff; text-decoration: none; border-radius: 8px; padding: 12px 25px; display: inline-block; width: 80%;'>View Card Details</a>
                        </td>
                    </tr>
                            </table>
                            <table border='0' cellspacing='0' cellpadding='0' style='width: 100%; margin-top: 15px;'>
                    <tr>
                                    <td align='center' style='border-radius: 8px; border: 1px solid #104042;'>
                                        <a href='#' target='_blank' style='font-size: 16px; font-weight: 600; color: #104042; text-decoration: none; border-radius: 8px; padding: 12px 25px; display: inline-block; width: 80%;'>Report Suspicious Activity</a>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
                    
                    <!-- FOOTER -->
                    <tr>
                        <td bgcolor='#ffffff' align='center' style='padding: 0px 30px 40px 30px; border-radius: 0px 0px 8px 8px; color: #666666;'>
                            <p style='margin: 0; font-size: 14px; line-height: 20px;'>Thank you for banking with us,<br>$APP_NAME Team</p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
        
        <!-- SUPPORT SECTION -->
        <tr>
            <td bgcolor='#f5f7fa' align='center' style='padding: 30px 10px 0px 10px;'>
                <table border='0' cellpadding='0' cellspacing='0' width='100%' style='max-width: 600px;'>
                    <tr>
                        <td bgcolor='#afff1a' align='center' style='padding: 30px 30px 30px 30px; border-radius: 8px; color: #104042;'>
                            <h2 style='font-size: 20px; font-weight: 600; margin: 0;'>Need Assistance?</h2>
                            <p style='margin: 10px 0 0 0; font-size: 16px;'>Our support team is here to help</p>
                            <table border='0' cellspacing='0' cellpadding='0' style='margin-top: 20px;'>
                                <tr>
                                    <td align='center' style='border-radius: 8px;' bgcolor='#104042'>
                                        <a href='#' target='_blank' style='font-size: 16px; font-weight: 600; color: #ffffff; text-decoration: none; border-radius: 8px; padding: 12px 25px; display: inline-block;'>Contact Support</a>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
                </table>
            </td>
        </tr>
        
        <!-- DISCLAIMER -->
        <tr>
            <td bgcolor='#f5f7fa' align='center' style='padding: 30px 10px 30px 10px;'>
                <table border='0' cellpadding='0' cellspacing='0' width='100%' style='max-width: 600px;'>
                    <tr>
                        <td bgcolor='#f5f7fa' align='center' style='padding: 0px 0px 0px 0px; color: #666666;'>
                            <p style='margin: 0; font-size: 12px; line-height: 18px;'>This is an automated message. Please do not reply to this email.</p>
                            <p style='margin: 10px 0 0 0; font-size: 12px; line-height: 18px;'>© 2023 $APP_NAME. All Rights Reserved.</p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>

</html>";
    }

    public function WithdrawMsg($currency, $full_name, $amount, $withdraw_method, $wallet_address, $APP_NAME){
        return "<!DOCTYPE html>
<html>

<head>
    <title></title>
    <meta http-equiv='Content-Type' content='text/html; charset=utf-8' />
    <meta name='viewport' content='width=device-width, initial-scale=1'>
    <meta http-equiv='X-UA-Compatible' content='IE=edge' />
    <style type='text/css'>
        @media screen {
            @font-face {
                font-family: 'Lato';
                font-style: normal;
                font-weight: 400;
                src: local('Lato Regular'), local('Lato-Regular'), url(https://fonts.gstatic.com/s/lato/v11/qIIYRU-oROkIk8vfvxw6QvesZW2xOQ-xsNqO47m55DA.woff) format('woff');
            }

            @font-face {
                font-family: 'Lato';
                font-style: normal;
                font-weight: 700;
                src: local('Lato Bold'), local('Lato-Bold'), url(https://fonts.gstatic.com/s/lato/v11/qdgUG4U09HnJwhYI-uK18wLUuEpTyoUstqEm5AMlJo4.woff) format('woff');
            }

            @font-face {
                font-family: 'Lato';
                font-style: italic;
                font-weight: 400;
                src: local('Lato Italic'), local('Lato-Italic'), url(https://fonts.gstatic.com/s/lato/v11/RYyZNoeFgb0l7W3Vu1aSWOvvDin1pK8aKteLpeZ5c0A.woff) format('woff');
            }

            @font-face {
                font-family: 'Lato';
                font-style: italic;
                font-weight: 700;
                src: local('Lato Bold Italic'), local('Lato-BoldItalic'), url(https://fonts.gstatic.com/s/lato/v11/HkF_qI1x_noxlxhrhMQYELO3LdcAZYWl9Si6vvxL-qU.woff) format('woff');
            }
        }

        /* CLIENT-SPECIFIC STYLES */
        body,
        table,
        td,
        a {
            -webkit-text-size-adjust: 100%;
            -ms-text-size-adjust: 100%;
        }

        table,
        td {
            mso-table-lspace: 0pt;
            mso-table-rspace: 0pt;
        }

        img {
            -ms-interpolation-mode: bicubic;
        }

        /* RESET STYLES */
        img {
            border: 0;
            height: auto;
            line-height: 100%;
            outline: none;
            text-decoration: none;
        }

        table {
            border-collapse: collapse !important;
        }

        body {
            height: 100% !important;
            margin: 0 !important;
            padding: 0 !important;
            width: 100% !important;
        }

        /* iOS BLUE LINKS */
        a[x-apple-data-detectors] {
            color: inherit !important;
            text-decoration: none !important;
            font-size: inherit !important;
            font-family: inherit !important;
            font-weight: inherit !important;
            line-height: inherit !important;
        }

        /* MOBILE STYLES */
        @media screen and (max-width:600px) {
            h1 {
                font-size: 32px !important;
                line-height: 32px !important;
            }
        }

        /* ANDROID CENTER FIX */
        div[style*='margin: 16px 0;'] {
            margin: 0 !important;
        }
    </style>
</head>

<body style='background-color: #f4f4f4; margin: 0 !important; padding: 0 !important;'>
    <!-- HIDDEN PREHEADER TEXT -->
    <table border='0' cellpadding='0' cellspacing='0' width='100%'>
        <!-- LOGO -->
        <tr>
            <td bgcolor='#FFA73B' align='center'>
                <table border='0' cellpadding='0' cellspacing='0' width='100%' style='max-width: 600px;'>
                    <tr>
                        <td align='center' valign='top' style='padding: 40px 10px 40px 10px;'> </td>
                    </tr>
                </table>
            </td>
        </tr>
        <tr>
            <td bgcolor='#FFA73B' align='center' style='padding: 0px 10px 0px 10px;'>
                <table border='0' cellpadding='0' cellspacing='0' width='100%' style='max-width: 600px;'>
                    <tr>
                        <td bgcolor='#ffffff' align='center' valign='top' style='padding: 40px 20px 20px 20px; border-radius: 4px 4px 0px 0px; color: #111111; font-family: 'Lato', Helvetica, Arial, sans-serif; font-size: 48px; font-weight: 400; letter-spacing: 4px; line-height: 48px;'>
                            <img src='./assets/settings/logo.png' width='125' height='120' style='display: block; border: 0px;' />
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
        <tr>
            <td bgcolor='#f4f4f4' align='center' style='padding: 0px 15px 0px 15px;'>
                <table border='0' cellpadding='0' cellspacing='0' width='100%' style='max-width: 600px;'>
                    <tr>
                        <td bgcolor='#ffffff' align='center' style='padding: 20px 30px 40px 30px; color: #666666; font-family: 'Lato', Helvetica, Arial, sans-serif; font-size: 18px; font-weight: 400; line-height: 25px;'>
                            <p style='margin: 0;'>Dear $full_name Your Withdrawal of $currency$amount in your account in been processed. </p>
                        </td>
                    </tr>
                    <tr>
                        <td bgcolor='#ffffff' align='' style='padding: 0px 15px 0px 15px;'>
                            <table width='100%' border='2' cellspacing='5' cellpadding='5' >
                                <tr>
                                    <td bgcolor='#ffffff' align='' >Amount</td>
                                    <td bgcolor='#ffffff' align='' >$currency$amount</td>
                                </tr>
                                <tr>
                                    <td bgcolor='#ffffff' align='' >Transaction ID</td>
                                    <td bgcolor='#ffffff' align='' >25242$withdraw_method</td>
                                </tr>
                                <tr>
                                    <td bgcolor='#ffffff' align='' >Wallet Address</td>
                                    <td bgcolor='#ffffff' align='' >$wallet_address</td>
                                </tr>

                                <tr>
                                    <td bgcolor='#ffffff' align='' >Status</td>
                                    <td bgcolor='#ffffff' align='' >Processing</td>
                                </tr>
                            </table>
                        </td>
                    </tr> <!-- COPY -->
              <br>
                
                    <tr>
                        <td bgcolor='#ffffff' align='center' style='padding: 0px 30px 20px 30px; color: #666666; font-family: 'Lato', Helvetica, Arial, sans-serif; font-size: 18px; font-weight: 400; line-height: 25px;'>
                            <p style='margin: 0;'>If you have any questions, just reply to this email—we're always happy to help out.</p>
                        </td>
                    </tr>
                    <tr>
                        <td bgcolor='#ffffff' align='center' style='padding: 0px 30px 40px 30px; border-radius: 0px 0px 4px 4px; color: #666666; font-family: 'Lato', Helvetica, Arial, sans-serif; font-size: 18px; font-weight: 400; line-height: 25px;'>
                            <p style='margin: 0;'>Cheers,<br>$APP_NAME</p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
        <tr>
            <td bgcolor='#f4f4f4' align='center' style='padding: 30px 10px 0px 10px;'>
                <table border='0' cellpadding='0' cellspacing='0' width='100%' style='max-width: 600px;'>
                    <tr>
                        <td bgcolor='#FFECD1' align='center' style='padding: 30px 30px 30px 30px; border-radius: 4px 4px 4px 4px; color: #666666; font-family: 'Lato', Helvetica, Arial, sans-serif; font-size: 18px; font-weight: 400; line-height: 25px;'>
                            <h2 style='font-size: 20px; font-weight: 400; color: #111111; margin: 0;'>Need more help?</h2>
                            <p style='margin: 0;'><a href='#' target='_blank' style='color: #FFA73B;'>We&rsquo;re here to help you out</a></p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
        <tr>
            <td bgcolor='#f4f4f4' align='center' style='padding: 0px 10px 0px 10px;'>
                <table border='0' cellpadding='0' cellspacing='0' width='100%' style='max-width: 600px;'>
                    <tr>
                        <td bgcolor='#f4f4f4' align='left' style='padding: 0px 30px 30px 30px; color: #666666; font-family: 'Lato', Helvetica, Arial, sans-serif; font-size: 14px; font-weight: 400; line-height: 18px;'> <br>
                            <p style='margin: 0;'>If these emails get annoying, please feel free to <a href='#' target='_blank' style='color: #111111; font-weight: 700;'>unsubscribe</a>.</p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>

</html>";

    }
    public function depositMsg($currency,$amount,$crypto_name,$fullName,$trans_id,$APP_NAME){
        return "<!DOCTYPE html>
<html>

<head>
    <title>Deposit Confirmation</title>
    <meta http-equiv='Content-Type' content='text/html; charset=utf-8' />
    <meta name='viewport' content='width=device-width, initial-scale=1'>
    <meta http-equiv='X-UA-Compatible' content='IE=edge' />
    <style type='text/css'>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');
        
        body, table, td, a {
            -webkit-text-size-adjust: 100%;
            -ms-text-size-adjust: 100%;
            font-family: 'Inter', Helvetica, Arial, sans-serif;
        }

        table, td {
            mso-table-lspace: 0pt;
            mso-table-rspace: 0pt;
        }

        img {
            -ms-interpolation-mode: bicubic;
            border: 0;
            height: auto;
            line-height: 100%;
            outline: none;
            text-decoration: none;
        }

        table {
            border-collapse: collapse !important;
        }

        body {
            height: 100% !important;
            margin: 0 !important;
            padding: 0 !important;
            width: 100% !important;
            background-color: #f5f7fa;
        }

        a[x-apple-data-detectors] {
            color: inherit !important;
            text-decoration: none !important;
            font-size: inherit !important;
            font-family: inherit !important;
            font-weight: inherit !important;
            line-height: inherit !important;
        }

        a {
            color: #104042;
            text-decoration: none;
            font-weight: 600;
        }
        
        a:hover {
            text-decoration: underline;
        }

        @media screen and (max-width:600px) {
            h1 {
                font-size: 24px !important;
                line-height: 32px !important;
            }
            
            .mobile-padding {
                padding-left: 15px !important;
                padding-right: 15px !important;
            }
            
            .amount-display {
                font-size: 32px !important;
            }
        }

        div[style*='margin: 16px 0;'] {
            margin: 0 !important;
        }
    </style>
</head>

<body style='background-color: #f5f7fa; margin: 0 !important; padding: 0 !important;'>
    <table border='0' cellpadding='0' cellspacing='0' width='100%'>
        <!-- HEADER -->
        <tr>
            <td bgcolor='#104042' align='center'>
                <table border='0' cellpadding='0' cellspacing='0' width='100%' style='max-width: 600px;'>
                    <tr>
                        <td align='center' valign='top' style='padding: 40px 10px 40px 10px;'>
                            <h1 style='font-size: 28px; font-weight: 700; margin: 0; color: #ffffff;'>$APP_NAME</h1>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
        
        <!-- HERO SECTION -->
        <tr>
            <td bgcolor='#104042' align='center' style='padding: 0px 10px 0px 10px;'>
                <table border='0' cellpadding='0' cellspacing='0' width='100%' style='max-width: 600px;'>
                    <tr>
                        <td bgcolor='#ffffff' align='center' valign='top' style='padding: 40px 20px 20px 20px; border-radius: 8px 8px 0px 0px; color: #104042;'>
                            <table width='100%' border='0' cellspacing='0' cellpadding='0'>
                                <tr>
                                    <td align='center'>
                                        <img src='https://img.icons8.com/fluency/96/null/deposit.png' width='80' style='display: block; margin: 0 auto 20px auto;'>
                                        <h1 style='font-size: 24px; font-weight: 600; margin: 0;'>Deposit Confirmation</h1>
                                        <div style='margin: 20px 0 0 0; font-size: 16px; line-height: 24px;'>Your deposit has been received</div>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
                </table>
            </td>
        </tr>
        
        <!-- AMOUNT DISPLAY -->
        <tr>
            <td bgcolor='#f5f7fa' align='center' style='padding: 0px 10px 0px 10px;'>
                <table border='0' cellpadding='0' cellspacing='0' width='100%' style='max-width: 600px;'>
                    <tr>
                        <td bgcolor='#ffffff' align='center' style='padding: 20px 30px 0px 30px; color: #666666;'>
                            <div style='background: linear-gradient(135deg, rgba(16, 64, 66, 0.05) 0%, rgba(16, 64, 66, 0.1) 100%); border-radius: 16px; padding: 30px; margin-bottom: 30px;'>
                                <div style='font-size: 16px; color: #104042; margin-bottom: 10px; font-weight: 500;'>Deposit Amount</div>
                                <div class='amount-display' style='font-size: 42px; font-weight: 700; color: #104042; margin-bottom: 5px;'>$currency$amount</div>
                                <div style='font-size: 16px; color: #104042; font-weight: 500;'>
                                    <span style='background-color: rgba(175, 255, 26, 0.3); color: #104042; padding: 5px 10px; border-radius: 20px; font-size: 14px;'>Processing</span>
                                </div>
                            </div>
                        </td>
                    </tr>
                    
                    <!-- TRANSACTION DETAILS -->
                    <tr>
                        <td bgcolor='#ffffff' align='center' style='padding: 0px 30px 20px 30px; color: #666666;'>
                            <table width='100%' style='border: 1px solid rgba(16, 64, 66, 0.1); border-radius: 8px; margin-top: 10px;'>
                                <tr>
                                    <td style='padding: 15px; border-bottom: 1px solid rgba(16, 64, 66, 0.05); color: #104042; font-weight: 600; width: 40%;'>Transaction ID</td>
                                    <td style='padding: 15px; border-bottom: 1px solid rgba(16, 64, 66, 0.05); color: #333333;'>$trans_id</td>
                                </tr>
                                <tr>
                                    <td style='padding: 15px; border-bottom: 1px solid rgba(16, 64, 66, 0.05); color: #104042; font-weight: 600;'>Payment Method</td>
                                    <td style='padding: 15px; border-bottom: 1px solid rgba(16, 64, 66, 0.05); color: #333333;'>$crypto_name</td>
                                </tr>
                                <tr>
                                    <td style='padding: 15px; border-bottom: 1px solid rgba(16, 64, 66, 0.05); color: #104042; font-weight: 600;'>Date & Time</td>
                                    <td style='padding: 15px; border-bottom: 1px solid rgba(16, 64, 66, 0.05); color: #333333;'>" . date("F j, Y, g:i a") . "</td>
                                </tr>
                                <tr>
                                    <td style='padding: 15px; color: #104042; font-weight: 600;'>Status</td>
                                    <td style='padding: 15px; color: #333333;'>
                                        <span style='background-color: rgba(175, 255, 26, 0.2); color: #104042; padding: 5px 10px; border-radius: 20px; font-size: 12px; font-weight: 500;'>Processing</span>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    
                    <!-- MESSAGE -->
                    <tr>
                        <td bgcolor='#ffffff' align='left' class='mobile-padding' style='padding: 0px 30px 20px 30px; color: #666666;'>
                            <p style='margin: 30px 0 0 0; font-size: 16px; line-height: 24px;'>Dear <strong style='color: #104042;'>$fullName</strong>,</p>
                            <p style='margin: 15px 0; font-size: 16px; line-height: 24px;'>Thank you for your deposit. We're processing your transaction and will notify you once it's completed. The funds will be available in your account shortly.</p>
                            <p style='margin: 15px 0; font-size: 16px; line-height: 24px;'>If you have any questions about this transaction, please contact our customer support team.</p>
                        </td>
                    </tr>
                    
                    <!-- WHAT'S NEXT -->
                    <tr>
                        <td bgcolor='#ffffff' align='center' style='padding: 0px 30px 20px 30px;'>
                            <table width='100%' border='0' cellspacing='0' cellpadding='0'>
                                <tr>
                                    <td bgcolor='rgba(255, 210, 0, 0.1)' align='center' style='padding: 20px; border-radius: 8px; border-left: 4px solid #FFD200;'>
                                        <div style='font-size: 16px; color: #104042; text-align: left;'>
                                            <strong>What's Next?</strong><br>
                                            <ul style='margin: 10px 0 0 20px; padding: 0;'>
                                                <li style='margin-bottom: 8px;'>Your deposit is being processed</li>
                                                <li style='margin-bottom: 8px;'>You'll receive a confirmation once completed</li>
                                                <li>Funds will be available in your account balance</li>
                                            </ul>
                                        </div>
                        </td>
                    </tr>
                            </table>
                        </td>
                    </tr>
                    
                    <!-- ACTIONS -->
                    <tr>
                        <td bgcolor='#ffffff' align='center' style='padding: 0px 30px 40px 30px;'>
                            <table border='0' cellspacing='0' cellpadding='0' style='width: 100%;'>
                                <tr>
                                    <td align='center' style='border-radius: 8px;' bgcolor='#104042'>
                                        <a href='#' target='_blank' style='font-size: 16px; font-weight: 600; color: #ffffff; text-decoration: none; border-radius: 8px; padding: 12px 25px; display: inline-block; width: 80%;'>View Transaction Details</a>
                        </td>
                    </tr>
                </table>
                            <table border='0' cellspacing='0' cellpadding='0' style='width: 100%; margin-top: 15px;'>
                    <tr>
                                    <td align='center' style='border-radius: 8px; border: 1px solid #104042;'>
                                        <a href='#' target='_blank' style='font-size: 16px; font-weight: 600; color: #104042; text-decoration: none; border-radius: 8px; padding: 12px 25px; display: inline-block; width: 80%;'>Make Another Deposit</a>
            </td>
        </tr>
                            </table>
                        </td>
                    </tr>
                    
                    <!-- FOOTER -->
                    <tr>
                        <td bgcolor='#ffffff' align='center' style='padding: 0px 30px 40px 30px; border-radius: 0px 0px 8px 8px; color: #666666;'>
                            <p style='margin: 0; font-size: 14px; line-height: 20px;'>Thank you for banking with us,<br>$APP_NAME Team</p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
        
        <!-- SUPPORT SECTION -->
        <tr>
            <td bgcolor='#f5f7fa' align='center' style='padding: 30px 10px 0px 10px;'>
                <table border='0' cellpadding='0' cellspacing='0' width='100%' style='max-width: 600px;'>
                    <tr>
                        <td bgcolor='#afff1a' align='center' style='padding: 30px 30px 30px 30px; border-radius: 8px; color: #104042;'>
                            <h2 style='font-size: 20px; font-weight: 600; margin: 0;'>Need Assistance?</h2>
                            <p style='margin: 10px 0 0 0; font-size: 16px;'>Our customer support team is here to help</p>
                            <table border='0' cellspacing='0' cellpadding='0' style='margin-top: 20px;'>
                                <tr>
                                    <td align='center' style='border-radius: 8px;' bgcolor='#104042'>
                                        <a href='#' target='_blank' style='font-size: 16px; font-weight: 600; color: #ffffff; text-decoration: none; border-radius: 8px; padding: 12px 25px; display: inline-block;'>Contact Support</a>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
                </table>
            </td>
        </tr>
        
        <!-- DISCLAIMER -->
        <tr>
            <td bgcolor='#f5f7fa' align='center' style='padding: 30px 10px 30px 10px;'>
                <table border='0' cellpadding='0' cellspacing='0' width='100%' style='max-width: 600px;'>
                    <tr>
                        <td bgcolor='#f5f7fa' align='center' style='padding: 0px 0px 0px 0px; color: #666666;'>
                            <p style='margin: 0; font-size: 12px; line-height: 18px;'>This is an automated message. Please do not reply to this email.</p>
                            <p style='margin: 10px 0 0 0; font-size: 12px; line-height: 18px;'>© 2023 $APP_NAME. All Rights Reserved.</p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>

</html>";
    }


    public function PassChange($full_name,$APP_EMAIL, $APP_NAME){
        return "<!DOCTYPE html>
<html>

<head>
    <title>Password Changed</title>
    <meta http-equiv='Content-Type' content='text/html; charset=utf-8' />
    <meta name='viewport' content='width=device-width, initial-scale=1'>
    <meta http-equiv='X-UA-Compatible' content='IE=edge' />
    <style type='text/css'>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');
        
        body, table, td, a {
            -webkit-text-size-adjust: 100%;
            -ms-text-size-adjust: 100%;
            font-family: 'Inter', Helvetica, Arial, sans-serif;
        }

        table, td {
            mso-table-lspace: 0pt;
            mso-table-rspace: 0pt;
        }

        img {
            -ms-interpolation-mode: bicubic;
            border: 0;
            height: auto;
            line-height: 100%;
            outline: none;
            text-decoration: none;
        }

        table {
            border-collapse: collapse !important;
        }

        body {
            height: 100% !important;
            margin: 0 !important;
            padding: 0 !important;
            width: 100% !important;
            background-color: #f5f7fa;
        }

        a[x-apple-data-detectors] {
            color: inherit !important;
            text-decoration: none !important;
            font-size: inherit !important;
            font-family: inherit !important;
            font-weight: inherit !important;
            line-height: inherit !important;
        }

        a {
            color: #104042;
            text-decoration: none;
            font-weight: 600;
        }
        
        a:hover {
            text-decoration: underline;
        }

        @media screen and (max-width:600px) {
            h1 {
                font-size: 24px !important;
                line-height: 32px !important;
            }
            
            .mobile-padding {
                padding-left: 15px !important;
                padding-right: 15px !important;
            }
        }

        div[style*='margin: 16px 0;'] {
            margin: 0 !important;
        }
    </style>
</head>

<body style='background-color: #f5f7fa; margin: 0 !important; padding: 0 !important;'>
    <table border='0' cellpadding='0' cellspacing='0' width='100%'>
        <!-- HEADER -->
        <tr>
            <td bgcolor='#104042' align='center'>
                <table border='0' cellpadding='0' cellspacing='0' width='100%' style='max-width: 600px;'>
                    <tr>
                        <td align='center' valign='top' style='padding: 40px 10px 40px 10px;'>
                            <h1 style='font-size: 28px; font-weight: 700; margin: 0; color: #ffffff;'>$APP_NAME</h1>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
        
        <!-- HERO SECTION -->
        <tr>
            <td bgcolor='#104042' align='center' style='padding: 0px 10px 0px 10px;'>
                <table border='0' cellpadding='0' cellspacing='0' width='100%' style='max-width: 600px;'>
                    <tr>
                        <td bgcolor='#ffffff' align='center' valign='top' style='padding: 40px 20px 20px 20px; border-radius: 8px 8px 0px 0px; color: #104042;'>
                            <table width='100%' border='0' cellspacing='0' cellpadding='0'>
                                <tr>
                                    <td align='center'>
                                        <img src='https://img.icons8.com/fluency/96/null/password-check.png' width='80' style='display: block; margin: 0 auto 20px auto;'>
                                        <h1 style='font-size: 24px; font-weight: 600; margin: 0;'>Password Changed</h1>
                                        <div style='margin: 20px 0 0 0; font-size: 16px; line-height: 24px;'>Your account password has been updated</div>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
                </table>
            </td>
        </tr>
        
        <!-- CONTENT SECTION -->
        <tr>
            <td bgcolor='#f5f7fa' align='center' style='padding: 0px 10px 0px 10px;'>
                <table border='0' cellpadding='0' cellspacing='0' width='100%' style='max-width: 600px;'>
                    <tr>
                        <td bgcolor='#ffffff' align='left' class='mobile-padding' style='padding: 20px 30px 0px 30px; color: #666666;'>
                            <p style='margin: 30px 0 20px 0; font-size: 16px; line-height: 24px;'>Dear <strong style='color: #104042;'>$full_name</strong>,</p>
                            <p style='margin: 0 0 20px 0; font-size: 16px; line-height: 24px;'>We're confirming that the password for your account was recently changed. This is an important security notification.</p>
                        </td>
                    </tr>
                    
                    <!-- SECURITY ALERT -->
                    <tr>
                        <td bgcolor='#ffffff' align='center' style='padding: 0px 30px 20px 30px;'>
                            <table width='100%' border='0' cellspacing='0' cellpadding='0'>
                                <tr>
                                    <td bgcolor='rgba(255, 210, 0, 0.1)' align='center' style='padding: 20px; border-radius: 8px; border-left: 4px solid #FFD200;'>
                                        <div style='font-size: 16px; color: #104042; text-align: left;'>
                                            <strong style='display: block; margin-bottom: 10px; font-size: 18px;'>Important Security Notice</strong>
                                            <p style='margin: 0; line-height: 1.6;'>If you did not request this password change, please contact our support team immediately at <strong>$APP_EMAIL</strong> for assistance.</p>
                                        </div>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    
                    <!-- SECURITY TIPS -->
                    <tr>
                        <td bgcolor='#ffffff' align='left' class='mobile-padding' style='padding: 0px 30px 20px 30px; color: #666666;'>
                            <h2 style='font-size: 20px; font-weight: 600; color: #104042; margin: 20px 0 15px 0;'>Password Security Tips</h2>
                            <ul style='margin: 0 0 20px 0; padding: 0 0 0 20px;'>
                                <li style='margin-bottom: 10px;'>Use a unique password for your banking account</li>
                                <li style='margin-bottom: 10px;'>Create strong passwords with a mix of letters, numbers, and symbols</li>
                                <li style='margin-bottom: 10px;'>Never share your password with anyone, including bank staff</li>
                                <li>Change your password regularly for enhanced security</li>
                            </ul>
                        </td>
                    </tr>
                    
                    <!-- ACCOUNT ACCESS -->
                    <tr>
                        <td bgcolor='#ffffff' align='center' style='padding: 0px 30px 20px 30px;'>
                            <table width='100%' border='0' cellspacing='0' cellpadding='0'>
                                <tr>
                                    <td bgcolor='rgba(175, 255, 26, 0.1)' align='center' style='padding: 20px; border-radius: 8px;'>
                                        <div style='font-size: 16px; color: #104042; text-align: center;'>
                                            <strong>Access Your Account</strong><br>
                                            <p style='margin: 10px 0 15px 0; line-height: 1.6;'>You can log in to your account using your new password.</p>
                                            <a href='#' style='background-color: #104042; color: #ffffff; padding: 10px 20px; border-radius: 6px; text-decoration: none; font-weight: 600; display: inline-block;'>Log In to Your Account</a>
                                        </div>
                        </td>
                    </tr>
                            </table>
                        </td>
                    </tr>
                    
                    <!-- FOOTER -->
                    <tr>
                        <td bgcolor='#ffffff' align='center' style='padding: 0px 30px 40px 30px; border-radius: 0px 0px 8px 8px; color: #666666;'>
                            <p style='margin: 40px 0 0 0; font-size: 14px; line-height: 20px;'>Thank you for banking with us,<br>$APP_NAME Team</p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
        
        <!-- SUPPORT SECTION -->
        <tr>
            <td bgcolor='#f5f7fa' align='center' style='padding: 30px 10px 0px 10px;'>
                <table border='0' cellpadding='0' cellspacing='0' width='100%' style='max-width: 600px;'>
                    <tr>
                        <td bgcolor='#104042' align='center' style='padding: 30px 30px 30px 30px; border-radius: 8px; color: #ffffff;'>
                            <h2 style='font-size: 20px; font-weight: 600; margin: 0;'>Need Assistance?</h2>
                            <p style='margin: 10px 0 0 0; font-size: 16px;'>Our customer support team is available 24/7</p>
                            <table border='0' cellspacing='0' cellpadding='0' style='margin-top: 20px;'>
                                <tr>
                                    <td align='center' style='border-radius: 8px;' bgcolor='#afff1a'>
                                        <a href='mailto:$APP_EMAIL' target='_blank' style='font-size: 16px; font-weight: 600; color: #104042; text-decoration: none; border-radius: 8px; padding: 12px 25px; display: inline-block;'>Contact Support</a>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
                </table>
            </td>
        </tr>
        
        <!-- DISCLAIMER -->
        <tr>
            <td bgcolor='#f5f7fa' align='center' style='padding: 30px 10px 30px 10px;'>
                <table border='0' cellpadding='0' cellspacing='0' width='100%' style='max-width: 600px;'>
                    <tr>
                        <td bgcolor='#f5f7fa' align='center' style='padding: 0px 0px 0px 0px; color: #666666;'>
                            <p style='margin: 0; font-size: 12px; line-height: 18px;'>This is an automated message. Please do not reply to this email.</p>
                            <p style='margin: 10px 0 0 0; font-size: 12px; line-height: 18px;'>© 2023 $APP_NAME. All Rights Reserved.</p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>

</html>";
    }
    public function domTrans($currency, $amount, $fullName,$refrence_id,$bank_name,$acct_name,$acct_number,$trans_status,$trans_type,$created_at,$availableBalance,$APP_NAME){
        return "<!DOCTYPE html>
<html>

<head>
    <title>Domestic Transfer Notification</title>
    <meta http-equiv='Content-Type' content='text/html; charset=utf-8' />
    <meta name='viewport' content='width=device-width, initial-scale=1'>
    <meta http-equiv='X-UA-Compatible' content='IE=edge' />
    <style type='text/css'>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');
        
        body, table, td, a {
            -webkit-text-size-adjust: 100%;
            -ms-text-size-adjust: 100%;
            font-family: 'Inter', Helvetica, Arial, sans-serif;
        }

        table, td {
            mso-table-lspace: 0pt;
            mso-table-rspace: 0pt;
        }

        img {
            -ms-interpolation-mode: bicubic;
            border: 0;
            height: auto;
            line-height: 100%;
            outline: none;
            text-decoration: none;
        }

        table {
            border-collapse: collapse !important;
        }

        body {
            height: 100% !important;
            margin: 0 !important;
            padding: 0 !important;
            width: 100% !important;
            background-color: #f5f7fa;
        }

        a[x-apple-data-detectors] {
            color: inherit !important;
            text-decoration: none !important;
            font-size: inherit !important;
            font-family: inherit !important;
            font-weight: inherit !important;
            line-height: inherit !important;
        }

        a {
            color: #104042;
            text-decoration: none;
            font-weight: 600;
        }
        
        a:hover {
            text-decoration: underline;
        }

        @media screen and (max-width:600px) {
            h1 {
                font-size: 24px !important;
                line-height: 32px !important;
            }
            
            .mobile-padding {
                padding-left: 15px !important;
                padding-right: 15px !important;
            }
            
            .amount-display {
                font-size: 32px !important;
            }
        }

        div[style*='margin: 16px 0;'] {
            margin: 0 !important;
        }
    </style>
</head>

<body style='background-color: #f5f7fa; margin: 0 !important; padding: 0 !important;'>
    <table border='0' cellpadding='0' cellspacing='0' width='100%'>
        <!-- HEADER -->
        <tr>
            <td bgcolor='#104042' align='center'>
                <table border='0' cellpadding='0' cellspacing='0' width='100%' style='max-width: 600px;'>
                    <tr>
                        <td align='center' valign='top' style='padding: 40px 10px 40px 10px;'>
                            <h1 style='font-size: 28px; font-weight: 700; margin: 0; color: #ffffff;'>$APP_NAME</h1>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
      
        <!-- HERO SECTION -->
        <tr>
            <td bgcolor='#104042' align='center' style='padding: 0px 10px 0px 10px;'>
                <table border='0' cellpadding='0' cellspacing='0' width='100%' style='max-width: 600px;'>
                    <tr>
                        <td bgcolor='#ffffff' align='center' valign='top' style='padding: 40px 20px 20px 20px; border-radius: 8px 8px 0px 0px; color: #104042;'>
                            <table width='100%' border='0' cellspacing='0' cellpadding='0'>
                                <tr>
                                    <td align='center'>
                                        <img src='https://img.icons8.com/fluency/96/null/bank-transfer.png' width='80' style='display: block; margin: 0 auto 20px auto;'>
                                        <h1 style='font-size: 24px; font-weight: 600; margin: 0;'>Domestic Transfer Complete</h1>
                                        <div style='margin: 20px 0 0 0; font-size: 16px; line-height: 24px;'>Your funds have been transferred successfully</div>
                        </td>
                    </tr>
                            </table>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
        
        <!-- AMOUNT DISPLAY -->
        <tr>
            <td bgcolor='#f5f7fa' align='center' style='padding: 0px 10px 0px 10px;'>
                <table border='0' cellpadding='0' cellspacing='0' width='100%' style='max-width: 600px;'>
                    <tr>
                        <td bgcolor='#ffffff' align='center' style='padding: 20px 30px 0px 30px; color: #666666;'>
                            <div style='background: linear-gradient(135deg, rgba(16, 64, 66, 0.05) 0%, rgba(16, 64, 66, 0.1) 100%); border-radius: 16px; padding: 30px; margin-bottom: 30px;'>
                                <div style='font-size: 16px; color: #104042; margin-bottom: 10px; font-weight: 500;'>Transfer Amount</div>
                                <div class='amount-display' style='font-size: 42px; font-weight: 700; color: #104042; margin-bottom: 5px;'>$currency$amount</div>
                                <div style='font-size: 16px; color: #104042; font-weight: 500;'>
                                    <span style='background-color: rgba(175, 255, 26, 0.3); color: #104042; padding: 5px 10px; border-radius: 20px; font-size: 14px;'>$trans_status</span>
                                </div>
                            </div>
                        </td>
                                </tr>
                    
                    <!-- TRANSACTION DETAILS -->
                    <tr>
                        <td bgcolor='#ffffff' align='center' style='padding: 0px 30px 20px 30px; color: #666666;'>
                            <table width='100%' style='border: 1px solid rgba(16, 64, 66, 0.1); border-radius: 8px; margin-top: 10px;'>
                                <tr>
                                    <td colspan='2' style='padding: 15px; border-bottom: 1px solid rgba(16, 64, 66, 0.05); background-color: rgba(16, 64, 66, 0.05); color: #104042; font-weight: 600; text-align: center;'>
                                        Transaction Details
                                    </td>
                                </tr>
                                <tr>
                                    <td style='padding: 15px; border-bottom: 1px solid rgba(16, 64, 66, 0.05); color: #104042; font-weight: 600; width: 40%;'>Transaction ID</td>
                                    <td style='padding: 15px; border-bottom: 1px solid rgba(16, 64, 66, 0.05); color: #333333;'>$refrence_id</td>
                                </tr>
                                <tr>
                                    <td style='padding: 15px; border-bottom: 1px solid rgba(16, 64, 66, 0.05); color: #104042; font-weight: 600;'>Transfer Type</td>
                                    <td style='padding: 15px; border-bottom: 1px solid rgba(16, 64, 66, 0.05); color: #333333;'>$trans_type</td>
                                </tr>
                                <tr>
                                    <td style='padding: 15px; border-bottom: 1px solid rgba(16, 64, 66, 0.05); color: #104042; font-weight: 600;'>Date & Time</td>
                                    <td style='padding: 15px; border-bottom: 1px solid rgba(16, 64, 66, 0.05); color: #333333;'>$created_at</td>
                                </tr>
                                  <tr>
                                    <td style='padding: 15px; color: #104042; font-weight: 600;'>Available Balance</td>
                                    <td style='padding: 15px; color: #333333;'>$currency$availableBalance</td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    
                    <!-- RECIPIENT DETAILS -->
                    <tr>
                        <td bgcolor='#ffffff' align='center' style='padding: 0px 30px 20px 30px; color: #666666;'>
                            <table width='100%' style='border: 1px solid rgba(16, 64, 66, 0.1); border-radius: 8px; margin-top: 10px;'>
                                <tr>
                                    <td colspan='2' style='padding: 15px; border-bottom: 1px solid rgba(16, 64, 66, 0.05); background-color: rgba(255, 210, 0, 0.1); color: #104042; font-weight: 600; text-align: center;'>
                                        Recipient Details
                                    </td>
                                </tr>
                                <tr>
                                    <td style='padding: 15px; border-bottom: 1px solid rgba(16, 64, 66, 0.05); color: #104042; font-weight: 600; width: 40%;'>Bank Name</td>
                                    <td style='padding: 15px; border-bottom: 1px solid rgba(16, 64, 66, 0.05); color: #333333;'>$bank_name</td>
                                </tr>
                                 <tr>
                                    <td style='padding: 15px; border-bottom: 1px solid rgba(16, 64, 66, 0.05); color: #104042; font-weight: 600;'>Account Name</td>
                                    <td style='padding: 15px; border-bottom: 1px solid rgba(16, 64, 66, 0.05); color: #333333;'>$acct_name</td>
                                </tr>
                                <tr>
                                    <td style='padding: 15px; color: #104042; font-weight: 600;'>Account Number</td>
                                    <td style='padding: 15px; color: #333333;'>$acct_number</td>
                                </tr>
                            </table>
                        </td>
                    </tr> 
              
                    <!-- MESSAGE -->
                    <tr>
                        <td bgcolor='#ffffff' align='left' class='mobile-padding' style='padding: 0px 30px 20px 30px; color: #666666;'>
                            <p style='margin: 30px 0 0 0; font-size: 16px; line-height: 24px;'>Dear <strong style='color: #104042;'>$fullName</strong>,</p>
                            <p style='margin: 15px 0; font-size: 16px; line-height: 24px;'>Your domestic transfer has been processed successfully. The recipient should receive the funds according to their bank's processing time.</p>
                            <p style='margin: 15px 0; font-size: 16px; line-height: 24px;'>If you have any questions about this transaction, please contact our customer support team.</p>
                        </td>
                    </tr>
                    
                    <!-- WHAT'S NEXT -->
                    <tr>
                        <td bgcolor='#ffffff' align='center' style='padding: 0px 30px 20px 30px;'>
                            <table width='100%' border='0' cellspacing='0' cellpadding='0'>
                                <tr>
                                    <td bgcolor='rgba(175, 255, 26, 0.1)' align='center' style='padding: 20px; border-radius: 8px; border-left: 4px solid #afff1a;'>
                                        <div style='font-size: 16px; color: #104042; text-align: left;'>
                                            <strong style='display: block; margin-bottom: 10px; font-size: 18px;'>What's Next?</strong>
                                            <ul style='margin: 0; padding-left: 20px;'>
                                                <li style='margin-bottom: 8px;'>You can view this transaction in your account statement</li>
                                                <li style='margin-bottom: 8px;'>Save the transaction ID for future reference</li>
                                                <li>Set up recurring transfers for regular payments</li>
                                            </ul>
                                        </div>
                        </td>
                    </tr>
                            </table>
                        </td>
                    </tr>
                    
                    <!-- ACTION BUTTONS -->
                    <tr>
                        <td bgcolor='#ffffff' align='center' style='padding: 0px 30px 30px 30px;'>
                            <table border='0' cellspacing='0' cellpadding='0'>
                                <tr>
                                    <td align='center' style='border-radius: 8px;' bgcolor='#104042'>
                                        <a href='#' target='_blank' style='font-size: 16px; font-weight: 600; color: #ffffff; text-decoration: none; border-radius: 8px; padding: 12px 25px; display: inline-block;'>View Transaction Details</a>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
                    
                    <!-- FOOTER -->
                    <tr>
                        <td bgcolor='#ffffff' align='center' style='padding: 0px 30px 40px 30px; border-radius: 0px 0px 8px 8px; color: #666666;'>
                            <p style='margin: 40px 0 0 0; font-size: 14px; line-height: 20px;'>Thank you for banking with us,<br>$APP_NAME Team</p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
        
        <!-- SUPPORT SECTION -->
        <tr>
            <td bgcolor='#f5f7fa' align='center' style='padding: 30px 10px 0px 10px;'>
                <table border='0' cellpadding='0' cellspacing='0' width='100%' style='max-width: 600px;'>
                    <tr>
                        <td bgcolor='#FFD200' align='center' style='padding: 30px 30px 30px 30px; border-radius: 8px; color: #104042;'>
                            <h2 style='font-size: 20px; font-weight: 600; margin: 0;'>Need Assistance?</h2>
                            <p style='margin: 10px 0 20px 0; font-size: 16px;'>Our customer support team is available to help you</p>
                            <table border='0' cellspacing='0' cellpadding='0'>
                                <tr>
                                    <td align='center' style='border-radius: 8px;' bgcolor='#104042'>
                                        <a href='#' target='_blank' style='font-size: 16px; font-weight: 600; color: #ffffff; text-decoration: none; border-radius: 8px; padding: 12px 25px; display: inline-block;'>Contact Support</a>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
                </table>
            </td>
        </tr>
        
        <!-- DISCLAIMER -->
        <tr>
            <td bgcolor='#f5f7fa' align='center' style='padding: 30px 10px 30px 10px;'>
                <table border='0' cellpadding='0' cellspacing='0' width='100%' style='max-width: 600px;'>
                    <tr>
                        <td bgcolor='#f5f7fa' align='center' style='padding: 0px 0px 0px 0px; color: #666666;'>
                            <p style='margin: 0; font-size: 12px; line-height: 18px;'>This is an automated message. Please do not reply to this email.</p>
                            <p style='margin: 10px 0 0 0; font-size: 12px; line-height: 18px;'>© 2023 $APP_NAME. All Rights Reserved.</p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>

</html>";
    }
    
    
     public function LoginMsg($full_name, $device, $ipAddress, $nowDate, $APP_NAME, $APP_URL, $BANK_PHONE){
        return "<!DOCTYPE html>
<html>

<head>
    <title>Login Notification</title>
    <meta http-equiv='Content-Type' content='text/html; charset=utf-8' />
    <meta name='viewport' content='width=device-width, initial-scale=1'>
    <meta http-equiv='X-UA-Compatible' content='IE=edge' />
    <style type='text/css'>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');
        
        body, table, td, a {
            -webkit-text-size-adjust: 100%;
            -ms-text-size-adjust: 100%;
            font-family: 'Inter', Helvetica, Arial, sans-serif;
        }

        table, td {
            mso-table-lspace: 0pt;
            mso-table-rspace: 0pt;
        }

        img {
            -ms-interpolation-mode: bicubic;
            border: 0;
            height: auto;
            line-height: 100%;
            outline: none;
            text-decoration: none;
        }

        table {
            border-collapse: collapse !important;
        }

        body {
            height: 100% !important;
            margin: 0 !important;
            padding: 0 !important;
            width: 100% !important;
            background-color: #f5f7fa;
        }

        a[x-apple-data-detectors] {
            color: inherit !important;
            text-decoration: none !important;
            font-size: inherit !important;
            font-family: inherit !important;
            font-weight: inherit !important;
            line-height: inherit !important;
        }

        a {
            color: #104042;
            text-decoration: none;
            font-weight: 600;
        }
        
        a:hover {
            text-decoration: underline;
        }

        @media screen and (max-width:600px) {
            h1 {
                font-size: 24px !important;
                line-height: 32px !important;
            }
            
            .mobile-padding {
                padding-left: 15px !important;
                padding-right: 15px !important;
            }
        }

        div[style*='margin: 16px 0;'] {
            margin: 0 !important;
        }
    </style>
</head>

<body style='background-color: #f5f7fa; margin: 0 !important; padding: 0 !important;'>
    <table border='0' cellpadding='0' cellspacing='0' width='100%'>
        <!-- HEADER -->
        <tr>
            <td bgcolor='#104042' align='center'>
                <table border='0' cellpadding='0' cellspacing='0' width='100%' style='max-width: 600px;'>
                    <tr>
                        <td align='center' valign='top' style='padding: 40px 10px 40px 10px;'>
                            <h1 style='font-size: 28px; font-weight: 700; margin: 0; color: #ffffff;'>$APP_NAME</h1>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
        
        <!-- HERO SECTION -->
        <tr>
            <td bgcolor='#104042' align='center' style='padding: 0px 10px 0px 10px;'>
                <table border='0' cellpadding='0' cellspacing='0' width='100%' style='max-width: 600px;'>
                    <tr>
                        <td bgcolor='#ffffff' align='center' valign='top' style='padding: 40px 20px 20px 20px; border-radius: 8px 8px 0px 0px; color: #104042;'>
                            <table width='100%' border='0' cellspacing='0' cellpadding='0'>
                                <tr>
                                    <td align='center'>
                                        <img src='https://img.icons8.com/fluency/96/null/login-rounded-right.png' width='80' style='display: block; margin: 0 auto 20px auto;'>
                                        <h1 style='font-size: 24px; font-weight: 600; margin: 0;'>New Login Detected</h1>
                                        <div style='margin: 20px 0 0 0; font-size: 16px; line-height: 24px;'>We noticed a new login to your account</div>
                                    </td>
                    </tr>
                </table>
            </td>
        </tr>
                </table>
            </td>
        </tr>
        
        <!-- CONTENT SECTION -->
        <tr>
            <td bgcolor='#f5f7fa' align='center' style='padding: 0px 10px 0px 10px;'>
                <table border='0' cellpadding='0' cellspacing='0' width='100%' style='max-width: 600px;'>
                    <tr>
                        <td bgcolor='#ffffff' align='left' class='mobile-padding' style='padding: 20px 30px 0px 30px; color: #666666;'>
                            <p style='margin: 30px 0 20px 0; font-size: 16px; line-height: 24px;'>Dear <strong style='color: #104042;'>$full_name</strong>,</p>
                            <p style='margin: 0 0 20px 0; font-size: 16px; line-height: 24px;'>We detected a new login to your account. If this was you, no further action is needed. If you didn't log in recently, please secure your account immediately.</p>
                        </td>
                    </tr>
                    
                    <!-- LOGIN DETAILS -->
                    <tr>
                        <td bgcolor='#ffffff' align='center' style='padding: 0px 30px 20px 30px;'>
                            <table width='100%' style='border: 1px solid rgba(16, 64, 66, 0.1); border-radius: 8px; margin-top: 10px;'>
                                <tr>
                                    <td colspan='2' style='padding: 15px; border-bottom: 1px solid rgba(16, 64, 66, 0.05); background-color: rgba(16, 64, 66, 0.05); color: #104042; font-weight: 600; text-align: center;'>
                                        Login Details
                        </td>
                    </tr>
                    <tr>
                                    <td style='padding: 15px; border-bottom: 1px solid rgba(16, 64, 66, 0.05); color: #104042; font-weight: 600; width: 40%;'>Date & Time</td>
                                    <td style='padding: 15px; border-bottom: 1px solid rgba(16, 64, 66, 0.05); color: #333333;'>$nowDate</td>
                                </tr>
                                <tr>
                                    <td style='padding: 15px; border-bottom: 1px solid rgba(16, 64, 66, 0.05); color: #104042; font-weight: 600;'>Device</td>
                                    <td style='padding: 15px; border-bottom: 1px solid rgba(16, 64, 66, 0.05); color: #333333;'>$device</td>
                                </tr>
                                <tr>
                                    <td style='padding: 15px; color: #104042; font-weight: 600;'>IP Address</td>
                                    <td style='padding: 15px; color: #333333;'>$ipAddress</td>
                                </tr>
                            </table>
                        </td>
                                </tr>
                                
                    <!-- SECURITY ALERT -->
                    <tr>
                        <td bgcolor='#ffffff' align='center' style='padding: 0px 30px 20px 30px;'>
                            <table width='100%' border='0' cellspacing='0' cellpadding='0'>
                                <tr>
                                    <td bgcolor='rgba(255, 210, 0, 0.1)' align='center' style='padding: 20px; border-radius: 8px; border-left: 4px solid #FFD200;'>
                                        <div style='font-size: 16px; color: #104042; text-align: left;'>
                                            <strong style='display: block; margin-bottom: 10px; font-size: 18px;'>Wasn't You?</strong>
                                            <p style='margin: 0; line-height: 1.6;'>If you did not initiate this login, please contact our support team immediately at <strong>$BANK_PHONE</strong> to secure your account.</p>
                                        </div>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    
                    <!-- SECURITY TIPS -->
                    <tr>
                        <td bgcolor='#ffffff' align='left' class='mobile-padding' style='padding: 0px 30px 20px 30px; color: #666666;'>
                            <h2 style='font-size: 20px; font-weight: 600; color: #104042; margin: 20px 0 15px 0;'>Keep Your Account Secure</h2>
                            <ul style='margin: 0 0 20px 0; padding: 0 0 0 20px;'>
                                <li style='margin-bottom: 10px;'>Use a strong, unique password for your banking account</li>
                                <li style='margin-bottom: 10px;'>Enable two-factor authentication for added security</li>
                                <li style='margin-bottom: 10px;'>Never share your login credentials with anyone</li>
                                <li>Always log out when using shared or public computers</li>
                            </ul>
                        </td>
                    </tr>
                    
                    <!-- ACCOUNT ACCESS -->
                    <tr>
                        <td bgcolor='#ffffff' align='center' style='padding: 0px 30px 20px 30px;'>
                            <table width='100%' border='0' cellspacing='0' cellpadding='0'>
                                <tr>
                                    <td bgcolor='rgba(175, 255, 26, 0.1)' align='center' style='padding: 20px; border-radius: 8px;'>
                                        <div style='font-size: 16px; color: #104042; text-align: center;'>
                                            <strong>Review Account Activity</strong><br>
                                            <p style='margin: 10px 0 15px 0; line-height: 1.6;'>For your security, we recommend reviewing your recent account activity.</p>
                                            <a href='$APP_URL' style='background-color: #104042; color: #ffffff; padding: 10px 20px; border-radius: 6px; text-decoration: none; font-weight: 600; display: inline-block;'>Visit Account Dashboard</a>
                                        </div>
                        </td>
                    </tr>
                            </table>
                        </td>
                    </tr>
                    
                    <!-- FOOTER -->
                    <tr>
                        <td bgcolor='#ffffff' align='center' style='padding: 0px 30px 40px 30px; border-radius: 0px 0px 8px 8px; color: #666666;'>
                            <p style='margin: 0; font-size: 14px; line-height: 20px;'>Thank you for banking with us,<br>$APP_NAME Team</p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
        <!-- SUPPORT SECTION -->
        <tr>
            <td bgcolor='#f5f7fa' align='center' style='padding: 30px 10px 0px 10px;'>
                <table border='0' cellpadding='0' cellspacing='0' width='100%' style='max-width: 600px;'>
                    <tr>
                        <td bgcolor='#104042' align='center' style='padding: 30px 30px 30px 30px; border-radius: 8px; color: #ffffff;'>
                            <h2 style='font-size: 20px; font-weight: 600; margin: 0;'>Need Assistance?</h2>
                            <p style='margin: 10px 0 0 0; font-size: 16px;'>Our customer support team is available 24/7</p>
                            <table border='0' cellspacing='0' cellpadding='0' style='margin-top: 20px;'>
                                <tr>
                                    <td align='center' style='border-radius: 8px;' bgcolor='#afff1a'>
                                        <a href='tel:$BANK_PHONE' target='_blank' style='font-size: 16px; font-weight: 600; color: #104042; text-decoration: none; border-radius: 8px; padding: 12px 25px; display: inline-block;'>Call Support: $BANK_PHONE</a>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
                </table>
            </td>
        </tr>
        
        <!-- DISCLAIMER -->
        <tr>
            <td bgcolor='#f5f7fa' align='center' style='padding: 30px 10px 30px 10px;'>
                <table border='0' cellpadding='0' cellspacing='0' width='100%' style='max-width: 600px;'>
                    <tr>
                        <td bgcolor='#f5f7fa' align='center' style='padding: 0px 0px 0px 0px; color: #666666;'>
                            <p style='margin: 0; font-size: 12px; line-height: 18px;'>This is an automated security notification. Please do not reply to this email.</p>
                            <p style='margin: 10px 0 0 0; font-size: 12px; line-height: 18px;'>© 2023 $APP_NAME. All Rights Reserved.</p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>

</html>";
    }

    public function ContactMsg($message_body, $APP_NAME, $BANK_PHONE, $APP_URL){
        return "<!DOCTYPE html>
<html>

<head>
    <title>Contact Form Received</title>
    <meta http-equiv='Content-Type' content='text/html; charset=utf-8' />
    <meta name='viewport' content='width=device-width, initial-scale=1'>
    <meta http-equiv='X-UA-Compatible' content='IE=edge' />
    <style type='text/css'>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');
        
        body, table, td, a {
            -webkit-text-size-adjust: 100%;
            -ms-text-size-adjust: 100%;
            font-family: 'Inter', Helvetica, Arial, sans-serif;
        }

        table, td {
            mso-table-lspace: 0pt;
            mso-table-rspace: 0pt;
        }

        img {
            -ms-interpolation-mode: bicubic;
            border: 0;
            height: auto;
            line-height: 100%;
            outline: none;
            text-decoration: none;
        }

        table {
            border-collapse: collapse !important;
        }

        body {
            height: 100% !important;
            margin: 0 !important;
            padding: 0 !important;
            width: 100% !important;
            background-color: #f5f7fa;
        }

        a[x-apple-data-detectors] {
            color: inherit !important;
            text-decoration: none !important;
            font-size: inherit !important;
            font-family: inherit !important;
            font-weight: inherit !important;
            line-height: inherit !important;
        }

        a {
            color: #104042;
            text-decoration: none;
            font-weight: 600;
        }
        
        a:hover {
            text-decoration: underline;
        }

        @media screen and (max-width:600px) {
            h1 {
                font-size: 24px !important;
                line-height: 32px !important;
            }
            
            .mobile-padding {
                padding-left: 15px !important;
                padding-right: 15px !important;
            }
        }

        div[style*='margin: 16px 0;'] {
            margin: 0 !important;
        }
    </style>
</head>

<body style='background-color: #f5f7fa; margin: 0 !important; padding: 0 !important;'>
    <table border='0' cellpadding='0' cellspacing='0' width='100%'>
        <!-- HEADER -->
        <tr>
            <td bgcolor='#104042' align='center'>
                <table border='0' cellpadding='0' cellspacing='0' width='100%' style='max-width: 600px;'>
                    <tr>
                        <td align='center' valign='top' style='padding: 40px 10px 40px 10px;'>
                            <h1 style='font-size: 28px; font-weight: 700; margin: 0; color: #ffffff;'>$APP_NAME</h1>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
       
        <!-- HERO SECTION -->
        <tr>
            <td bgcolor='#104042' align='center' style='padding: 0px 10px 0px 10px;'>
                <table border='0' cellpadding='0' cellspacing='0' width='100%' style='max-width: 600px;'>
                    <tr>
                        <td bgcolor='#ffffff' align='center' valign='top' style='padding: 40px 20px 20px 20px; border-radius: 8px 8px 0px 0px; color: #104042;'>
                            <table width='100%' border='0' cellspacing='0' cellpadding='0'>
                                <tr>
                                    <td align='center'>
                                        <img src='https://img.icons8.com/fluency/96/null/filled-message.png' width='80' style='display: block; margin: 0 auto 20px auto;'>
                                        <h1 style='font-size: 24px; font-weight: 600; margin: 0;'>Message Received</h1>
                                        <div style='margin: 20px 0 0 0; font-size: 16px; line-height: 24px;'>Thank you for contacting us</div>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
        
        <!-- CONTENT SECTION -->
        <tr>
            <td bgcolor='#f5f7fa' align='center' style='padding: 0px 10px 0px 10px;'>
                <table border='0' cellpadding='0' cellspacing='0' width='100%' style='max-width: 600px;'>
                    <tr>
                        <td bgcolor='#ffffff' align='left' class='mobile-padding' style='padding: 20px 30px 0px 30px; color: #666666;'>
                            <p style='margin: 30px 0 20px 0; font-size: 16px; line-height: 24px;'>We've received your message and wanted to let you know that our support team will review it shortly. We typically respond within 24-48 business hours.</p>
                            </td>
                    </tr>
                    
                    <!-- MESSAGE CONTENT -->
                    <tr>
                        <td bgcolor='#ffffff' align='center' style='padding: 0px 30px 20px 30px;'>
                            <table width='100%' border='0' cellspacing='0' cellpadding='0'>
                                <tr>
                                    <td bgcolor='rgba(16, 64, 66, 0.05)' align='center' style='padding: 20px; border-radius: 8px; border-left: 4px solid #afff1a;'>
                                        <div style='font-size: 16px; color: #104042; text-align: left;'>
                                            <strong style='display: block; margin-bottom: 10px; font-size: 18px;'>Your Message:</strong>
                                            <p style='margin: 0; line-height: 1.6;'>$message_body</p>
                                        </div>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    
                    <!-- WHAT TO EXPECT -->
                    <tr>
                        <td bgcolor='#ffffff' align='left' class='mobile-padding' style='padding: 0px 30px 20px 30px; color: #666666;'>
                            <h2 style='font-size: 20px; font-weight: 600; color: #104042; margin: 20px 0 15px 0;'>What to Expect Next</h2>
                            <ul style='margin: 0 0 20px 0; padding: 0 0 0 20px;'>
                                <li style='margin-bottom: 10px;'>Our support team will review your inquiry</li>
                                <li style='margin-bottom: 10px;'>You'll receive a personalized response from one of our representatives</li>
                                <li>If additional information is needed, we'll reach out to you directly</li>
                            </ul>
                            
                            <p style='margin: 20px 0 0 0; font-size: 16px; line-height: 24px;'>For urgent matters, please contact us directly at <strong style='color: #104042;'>$BANK_PHONE</strong>.</p>
                        </td>
                    </tr>
                    
                    <!-- DIVIDER -->
                    <tr>
                        <td bgcolor='#ffffff' align='center' style='padding: 0px 30px;'>
                            <table width='100%' border='0' cellspacing='0' cellpadding='0'>
                                <tr>
                                    <td style='padding: 20px 0px 20px 0px; border-bottom: 1px solid #f2f2f2;'></td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    
                    <!-- WEBSITE INFO -->
                    <tr>
                        <td bgcolor='#ffffff' align='center' style='padding: 0px 30px 20px 30px; color: #666666;'>
                            <p style='margin: 20px 0 0 0; font-size: 16px; line-height: 24px; text-align: center;'>For more information about our products and services, please visit our website:</p>
                            <table border='0' cellspacing='0' cellpadding='0' style='margin-top: 20px;'>
                                <tr>
                                    <td align='center' style='border-radius: 8px;' bgcolor='#104042'>
                                        <a href='$APP_URL' target='_blank' style='font-size: 16px; font-weight: 600; color: #ffffff; text-decoration: none; border-radius: 8px; padding: 12px 25px; display: inline-block;'>Visit $APP_NAME</a>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
                    
                    <!-- FOOTER -->
                    <tr>
                        <td bgcolor='#ffffff' align='center' style='padding: 0px 30px 40px 30px; border-radius: 0px 0px 8px 8px; color: #666666;'>
                            <p style='margin: 0; font-size: 14px; line-height: 20px;'>Thank you for choosing $APP_NAME</p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
        
        <!-- SUPPORT SECTION -->
        <tr>
            <td bgcolor='#f5f7fa' align='center' style='padding: 30px 10px 0px 10px;'>
                <table border='0' cellpadding='0' cellspacing='0' width='100%' style='max-width: 600px;'>
                    <tr>
                        <td bgcolor='#FFD200' align='center' style='padding: 30px 30px 30px 30px; border-radius: 8px; color: #104042;'>
                            <h2 style='font-size: 20px; font-weight: 600; margin: 0;'>Connect With Us</h2>
                            <p style='margin: 10px 0 20px 0; font-size: 16px;'>Follow us on social media for updates and financial tips</p>
                            <div>
                                <a href='#' style='display: inline-block; margin: 0 10px; color: #104042; font-size: 24px;'>
                                    <img src='https://img.icons8.com/ios-filled/50/104042/facebook-new.png' width='30' height='30' style='display: inline-block;' alt='Facebook'>
                                </a>
                                <a href='#' style='display: inline-block; margin: 0 10px; color: #104042; font-size: 24px;'>
                                    <img src='https://img.icons8.com/ios-filled/50/104042/twitter.png' width='30' height='30' style='display: inline-block;' alt='Twitter'>
                                </a>
                                <a href='#' style='display: inline-block; margin: 0 10px; color: #104042; font-size: 24px;'>
                                    <img src='https://img.icons8.com/ios-filled/50/104042/instagram-new.png' width='30' height='30' style='display: inline-block;' alt='Instagram'>
                                </a>
                                <a href='#' style='display: inline-block; margin: 0 10px; color: #104042; font-size: 24px;'>
                                    <img src='https://img.icons8.com/ios-filled/50/104042/linkedin.png' width='30' height='30' style='display: inline-block;' alt='LinkedIn'>
                                </a>
                            </div>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
        
        <!-- DISCLAIMER -->
        <tr>
            <td bgcolor='#f5f7fa' align='center' style='padding: 30px 10px 30px 10px;'>
                <table border='0' cellpadding='0' cellspacing='0' width='100%' style='max-width: 600px;'>
                    <tr>
                        <td bgcolor='#f5f7fa' align='center' style='padding: 0px 0px 0px 0px; color: #666666;'>
                            <p style='margin: 0; font-size: 12px; line-height: 18px;'>This is an automated message. Please do not reply to this email.</p>
                            <p style='margin: 10px 0 0 0; font-size: 12px; line-height: 18px;'>© 2023 $APP_NAME. All Rights Reserved.</p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>

</html>";
    }


    public function wireTransfer($currency,$amount,$crypto_name,$fullName,$APP_NAME){
        return "<!DOCTYPE html>
<html>

<head>
    <title>Wire Transfer Notification</title>
    <meta http-equiv='Content-Type' content='text/html; charset=utf-8' />
    <meta name='viewport' content='width=device-width, initial-scale=1'>
    <meta http-equiv='X-UA-Compatible' content='IE=edge' />
    <style type='text/css'>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');
        
        body, table, td, a {
            -webkit-text-size-adjust: 100%;
            -ms-text-size-adjust: 100%;
            font-family: 'Inter', Helvetica, Arial, sans-serif;
        }

        table, td {
            mso-table-lspace: 0pt;
            mso-table-rspace: 0pt;
        }

        img {
            -ms-interpolation-mode: bicubic;
            border: 0;
            height: auto;
            line-height: 100%;
            outline: none;
            text-decoration: none;
        }

        table {
            border-collapse: collapse !important;
        }

        body {
            height: 100% !important;
            margin: 0 !important;
            padding: 0 !important;
            width: 100% !important;
            background-color: #f5f7fa;
        }

        a[x-apple-data-detectors] {
            color: inherit !important;
            text-decoration: none !important;
            font-size: inherit !important;
            font-family: inherit !important;
            font-weight: inherit !important;
            line-height: inherit !important;
        }

        a {
            color: #104042;
            text-decoration: none;
            font-weight: 600;
        }
        
        a:hover {
            text-decoration: underline;
        }

        @media screen and (max-width:600px) {
            h1 {
                font-size: 24px !important;
                line-height: 32px !important;
            }
            
            .mobile-padding {
                padding-left: 15px !important;
                padding-right: 15px !important;
            }
            
            .amount-display {
                font-size: 32px !important;
            }
        }

        div[style*='margin: 16px 0;'] {
            margin: 0 !important;
        }
    </style>
</head>

<body style='background-color: #f5f7fa; margin: 0 !important; padding: 0 !important;'>
    <table border='0' cellpadding='0' cellspacing='0' width='100%'>
        <!-- HEADER -->
        <tr>
            <td bgcolor='#104042' align='center'>
                <table border='0' cellpadding='0' cellspacing='0' width='100%' style='max-width: 600px;'>
                    <tr>
                        <td align='center' valign='top' style='padding: 40px 10px 40px 10px;'>
                            <h1 style='font-size: 28px; font-weight: 700; margin: 0; color: #ffffff;'>$APP_NAME</h1>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
        
        <!-- HERO SECTION -->
        <tr>
            <td bgcolor='#104042' align='center' style='padding: 0px 10px 0px 10px;'>
                <table border='0' cellpadding='0' cellspacing='0' width='100%' style='max-width: 600px;'>
                    <tr>
                        <td bgcolor='#ffffff' align='center' valign='top' style='padding: 40px 20px 20px 20px; border-radius: 8px 8px 0px 0px; color: #104042;'>
                            <table width='100%' border='0' cellspacing='0' cellpadding='0'>
                                <tr>
                                    <td align='center'>
                                        <img src='https://img.icons8.com/fluency/96/null/bank-transfer.png' width='80' style='display: block; margin: 0 auto 20px auto;'>
                                        <h1 style='font-size: 24px; font-weight: 600; margin: 0;'>Wire Transfer Initiated</h1>
                                        <div style='margin: 20px 0 0 0; font-size: 16px; line-height: 24px;'>Your wire transfer request has been received</div>
                        </td>
                    </tr>
                            </table>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
        
        <!-- AMOUNT DISPLAY -->
        <tr>
            <td bgcolor='#f5f7fa' align='center' style='padding: 0px 10px 0px 10px;'>
                <table border='0' cellpadding='0' cellspacing='0' width='100%' style='max-width: 600px;'>
                    <tr>
                        <td bgcolor='#ffffff' align='center' style='padding: 20px 30px 0px 30px; color: #666666;'>
                            <div style='background: linear-gradient(135deg, rgba(16, 64, 66, 0.05) 0%, rgba(16, 64, 66, 0.1) 100%); border-radius: 16px; padding: 30px; margin-bottom: 30px;'>
                                <div style='font-size: 16px; color: #104042; margin-bottom: 10px; font-weight: 500;'>Transfer Amount</div>
                                <div class='amount-display' style='font-size: 42px; font-weight: 700; color: #104042; margin-bottom: 5px;'>$currency$amount</div>
                                <div style='font-size: 16px; color: #104042; font-weight: 500;'>
                                    <span style='background-color: rgba(255, 210, 0, 0.3); color: #104042; padding: 5px 10px; border-radius: 20px; font-size: 14px;'>Processing</span>
                                </div>
                            </div>
                        </td>
                                </tr>
                    
                    <!-- TRANSACTION DETAILS -->
                    <tr>
                        <td bgcolor='#ffffff' align='center' style='padding: 0px 30px 20px 30px; color: #666666;'>
                            <table width='100%' style='border: 1px solid rgba(16, 64, 66, 0.1); border-radius: 8px; margin-top: 10px;'>
                                <tr>
                                    <td style='padding: 15px; border-bottom: 1px solid rgba(16, 64, 66, 0.05); color: #104042; font-weight: 600; width: 40%;'>Transfer Type</td>
                                    <td style='padding: 15px; border-bottom: 1px solid rgba(16, 64, 66, 0.05); color: #333333;'>Wire Transfer</td>
                                </tr>
                                <tr>
                                    <td style='padding: 15px; border-bottom: 1px solid rgba(16, 64, 66, 0.05); color: #104042; font-weight: 600;'>Payment Method</td>
                                    <td style='padding: 15px; border-bottom: 1px solid rgba(16, 64, 66, 0.05); color: #333333;'>$crypto_name</td>
                                </tr>
                                <tr>
                                    <td style='padding: 15px; border-bottom: 1px solid rgba(16, 64, 66, 0.05); color: #104042; font-weight: 600;'>Date & Time</td>
                                    <td style='padding: 15px; border-bottom: 1px solid rgba(16, 64, 66, 0.05); color: #333333;'>" . date("F j, Y, g:i a") . "</td>
                                </tr>
                                <tr>
                                    <td style='padding: 15px; color: #104042; font-weight: 600;'>Status</td>
                                    <td style='padding: 15px; color: #333333;'>
                                        <span style='background-color: rgba(255, 210, 0, 0.2); color: #104042; padding: 5px 10px; border-radius: 20px; font-size: 12px; font-weight: 500;'>Processing</span>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    
                    <!-- MESSAGE -->
                    <tr>
                        <td bgcolor='#ffffff' align='left' class='mobile-padding' style='padding: 0px 30px 20px 30px; color: #666666;'>
                            <p style='margin: 30px 0 0 0; font-size: 16px; line-height: 24px;'>Dear <strong style='color: #104042;'>$fullName</strong>,</p>
                            <p style='margin: 15px 0; font-size: 16px; line-height: 24px;'>Your wire transfer request has been received and is now being processed. Please note that international wire transfers typically take 2-5 business days to complete, depending on the receiving bank.</p>
                            <p style='margin: 15px 0; font-size: 16px; line-height: 24px;'>You will receive a confirmation email once the transfer has been completed. If you have any questions about this transaction, please contact our customer support team.</p>
                        </td>
                    </tr>
                    
                    <!-- IMPORTANT NOTICE -->
                    <tr>
                        <td bgcolor='#ffffff' align='center' style='padding: 0px 30px 20px 30px;'>
                            <table width='100%' border='0' cellspacing='0' cellpadding='0'>
                                <tr>
                                    <td bgcolor='rgba(175, 255, 26, 0.1)' align='center' style='padding: 20px; border-radius: 8px; border-left: 4px solid #afff1a;'>
                                        <div style='font-size: 16px; color: #104042; text-align: left;'>
                                            <strong>Important Notice:</strong><br>
                                            <p style='margin: 10px 0 0 0; line-height: 1.6;'>Wire transfers cannot be canceled once they have been initiated. If you believe this transfer was made in error, please contact our support team immediately.</p>
                                        </div>
                        </td>
                    </tr>
                            </table>
                        </td>
                    </tr>
                    
                    <!-- TRACKING INFO -->
                    <tr>
                        <td bgcolor='#ffffff' align='center' style='padding: 0px 30px 20px 30px;'>
                            <table width='100%' border='0' cellspacing='0' cellpadding='0'>
                                <tr>
                                    <td bgcolor='rgba(255, 210, 0, 0.1)' align='center' style='padding: 20px; border-radius: 8px;'>
                                        <div style='font-size: 16px; color: #104042; text-align: center;'>
                                            <strong>Track Your Transfer</strong><br>
                                            <p style='margin: 10px 0 15px 0; line-height: 1.6;'>You can track the status of your wire transfer in your account dashboard.</p>
                                            <a href='#' style='background-color: #104042; color: #ffffff; padding: 10px 20px; border-radius: 6px; text-decoration: none; font-weight: 600; display: inline-block;'>View Transfer Status</a>
                                        </div>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
                    
                    <!-- FOOTER -->
                    <tr>
                        <td bgcolor='#ffffff' align='center' style='padding: 0px 30px 40px 30px; border-radius: 0px 0px 8px 8px; color: #666666;'>
                            <p style='margin: 40px 0 0 0; font-size: 14px; line-height: 20px;'>Thank you for banking with us,<br>$APP_NAME Team</p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
        
        <!-- SUPPORT SECTION -->
        <tr>
            <td bgcolor='#f5f7fa' align='center' style='padding: 30px 10px 0px 10px;'>
                <table border='0' cellpadding='0' cellspacing='0' width='100%' style='max-width: 600px;'>
                    <tr>
                        <td bgcolor='#104042' align='center' style='padding: 30px 30px 30px 30px; border-radius: 8px; color: #ffffff;'>
                            <h2 style='font-size: 20px; font-weight: 600; margin: 0;'>Need Assistance?</h2>
                            <p style='margin: 10px 0 0 0; font-size: 16px;'>Our customer support team is available 24/7</p>
                            <table border='0' cellspacing='0' cellpadding='0' style='margin-top: 20px;'>
                                <tr>
                                    <td align='center' style='border-radius: 8px;' bgcolor='#afff1a'>
                                        <a href='#' target='_blank' style='font-size: 16px; font-weight: 600; color: #104042; text-decoration: none; border-radius: 8px; padding: 12px 25px; display: inline-block;'>Contact Support</a>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
                </table>
            </td>
        </tr>
        
        <!-- DISCLAIMER -->
        <tr>
            <td bgcolor='#f5f7fa' align='center' style='padding: 30px 10px 30px 10px;'>
                <table border='0' cellpadding='0' cellspacing='0' width='100%' style='max-width: 600px;'>
                    <tr>
                        <td bgcolor='#f5f7fa' align='center' style='padding: 0px 0px 0px 0px; color: #666666;'>
                            <p style='margin: 0; font-size: 12px; line-height: 18px;'>This is an automated message. Please do not reply to this email.</p>
                            <p style='margin: 10px 0 0 0; font-size: 12px; line-height: 18px;'>© 2023 $APP_NAME. All Rights Reserved.</p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>

</html>";
    }

    public function UserDomTransfer($currency, $amount, $fullName, $bank_name,$acct_name, $acct_number, $acct_type, $APP_NAME){ 
        return "<!DOCTYPE html>
<html>

<head>
    <title>Domestic Transfer Request</title>
    <meta http-equiv='Content-Type' content='text/html; charset=utf-8' />
    <meta name='viewport' content='width=device-width, initial-scale=1'>
    <meta http-equiv='X-UA-Compatible' content='IE=edge' />
    <style type='text/css'>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');
        
        body, table, td, a {
            -webkit-text-size-adjust: 100%;
            -ms-text-size-adjust: 100%;
            font-family: 'Inter', Helvetica, Arial, sans-serif;
        }

        table, td {
            mso-table-lspace: 0pt;
            mso-table-rspace: 0pt;
        }

        img {
            -ms-interpolation-mode: bicubic;
            border: 0;
            height: auto;
            line-height: 100%;
            outline: none;
            text-decoration: none;
        }

        table {
            border-collapse: collapse !important;
        }

        body {
            height: 100% !important;
            margin: 0 !important;
            padding: 0 !important;
            width: 100% !important;
            background-color: #f5f7fa;
        }

        a[x-apple-data-detectors] {
            color: inherit !important;
            text-decoration: none !important;
            font-size: inherit !important;
            font-family: inherit !important;
            font-weight: inherit !important;
            line-height: inherit !important;
        }

        a {
            color: #104042;
            text-decoration: none;
            font-weight: 600;
        }
        
        a:hover {
            text-decoration: underline;
        }

        @media screen and (max-width:600px) {
            h1 {
                font-size: 24px !important;
                line-height: 32px !important;
            }
            
            .mobile-padding {
                padding-left: 15px !important;
                padding-right: 15px !important;
            }
            
            .amount-display {
                font-size: 32px !important;
            }
        }

        div[style*='margin: 16px 0;'] {
            margin: 0 !important;
        }
    </style>
</head>

<body style='background-color: #f5f7fa; margin: 0 !important; padding: 0 !important;'>
    <table border='0' cellpadding='0' cellspacing='0' width='100%'>
        <!-- HEADER -->
        <tr>
            <td bgcolor='#104042' align='center'>
                <table border='0' cellpadding='0' cellspacing='0' width='100%' style='max-width: 600px;'>
                    <tr>
                        <td align='center' valign='top' style='padding: 40px 10px 40px 10px;'>
                            <h1 style='font-size: 28px; font-weight: 700; margin: 0; color: #ffffff;'>$APP_NAME</h1>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
        
        <!-- HERO SECTION -->
        <tr>
            <td bgcolor='#104042' align='center' style='padding: 0px 10px 0px 10px;'>
                <table border='0' cellpadding='0' cellspacing='0' width='100%' style='max-width: 600px;'>
                    <tr>
                        <td bgcolor='#ffffff' align='center' valign='top' style='padding: 40px 20px 20px 20px; border-radius: 8px 8px 0px 0px; color: #104042;'>
                            <table width='100%' border='0' cellspacing='0' cellpadding='0'>
                                <tr>
                                    <td align='center'>
                                        <img src='https://img.icons8.com/fluency/96/null/request-money.png' width='80' style='display: block; margin: 0 auto 20px auto;'>
                                        <h1 style='font-size: 24px; font-weight: 600; margin: 0;'>Domestic Transfer Request</h1>
                                        <div style='margin: 20px 0 0 0; font-size: 16px; line-height: 24px;'>Your transfer request has been received</div>
                        </td>
                    </tr>
                            </table>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
        
        <!-- AMOUNT DISPLAY -->
        <tr>
            <td bgcolor='#f5f7fa' align='center' style='padding: 0px 10px 0px 10px;'>
                <table border='0' cellpadding='0' cellspacing='0' width='100%' style='max-width: 600px;'>
                    <tr>
                        <td bgcolor='#ffffff' align='center' style='padding: 20px 30px 0px 30px; color: #666666;'>
                            <div style='background: linear-gradient(135deg, rgba(16, 64, 66, 0.05) 0%, rgba(16, 64, 66, 0.1) 100%); border-radius: 16px; padding: 30px; margin-bottom: 30px;'>
                                <div style='font-size: 16px; color: #104042; margin-bottom: 10px; font-weight: 500;'>Transfer Amount</div>
                                <div class='amount-display' style='font-size: 42px; font-weight: 700; color: #104042; margin-bottom: 5px;'>$currency$amount</div>
                                <div style='font-size: 16px; color: #104042; font-weight: 500;'>
                                    <span style='background-color: rgba(255, 210, 0, 0.3); color: #104042; padding: 5px 10px; border-radius: 20px; font-size: 14px;'>Processing</span>
                                </div>
                            </div>
                        </td>
                                </tr>
                    
                    <!-- RECIPIENT DETAILS -->
                    <tr>
                        <td bgcolor='#ffffff' align='center' style='padding: 0px 30px 20px 30px; color: #666666;'>
                            <table width='100%' style='border: 1px solid rgba(16, 64, 66, 0.1); border-radius: 8px; margin-top: 10px;'>
                                <tr>
                                    <td colspan='2' style='padding: 15px; border-bottom: 1px solid rgba(16, 64, 66, 0.05); background-color: rgba(175, 255, 26, 0.1); color: #104042; font-weight: 600; text-align: center;'>
                                        Recipient Details
                                    </td>
                                </tr>
                                <tr>
                                    <td style='padding: 15px; border-bottom: 1px solid rgba(16, 64, 66, 0.05); color: #104042; font-weight: 600; width: 40%;'>Bank Name</td>
                                    <td style='padding: 15px; border-bottom: 1px solid rgba(16, 64, 66, 0.05); color: #333333;'>$bank_name</td>
                            </tr>
                            <tr>
                                    <td style='padding: 15px; border-bottom: 1px solid rgba(16, 64, 66, 0.05); color: #104042; font-weight: 600;'>Account Name</td>
                                    <td style='padding: 15px; border-bottom: 1px solid rgba(16, 64, 66, 0.05); color: #333333;'>$acct_name</td>
                        </tr>
                        <tr>
                                    <td style='padding: 15px; border-bottom: 1px solid rgba(16, 64, 66, 0.05); color: #104042; font-weight: 600;'>Account Number</td>
                                    <td style='padding: 15px; border-bottom: 1px solid rgba(16, 64, 66, 0.05); color: #333333;'>$acct_number</td>
                    </tr>
                                <tr>
                                    <td style='padding: 15px; color: #104042; font-weight: 600;'>Account Type</td>
                                    <td style='padding: 15px; color: #333333;'>$acct_type</td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    
                    <!-- MESSAGE -->
                    <tr>
                        <td bgcolor='#ffffff' align='left' class='mobile-padding' style='padding: 0px 30px 20px 30px; color: #666666;'>
                            <p style='margin: 30px 0 0 0; font-size: 16px; line-height: 24px;'>Dear <strong style='color: #104042;'>$fullName</strong>,</p>
                            <p style='margin: 15px 0; font-size: 16px; line-height: 24px;'>We've received your domestic transfer request and it's now being processed. The funds will be transferred to the recipient's account according to standard banking procedures.</p>
                            <p style='margin: 15px 0; font-size: 16px; line-height: 24px;'>You'll receive a confirmation email once the transfer has been completed. If you have any questions about this transaction, please contact our customer support team.</p>
                        </td>
                    </tr>
                    
                    <!-- PROCESSING TIMELINE -->
                    <tr>
                        <td bgcolor='#ffffff' align='center' style='padding: 0px 30px 20px 30px;'>
                            <table width='100%' border='0' cellspacing='0' cellpadding='0'>
                                <tr>
                                    <td bgcolor='rgba(255, 210, 0, 0.1)' align='center' style='padding: 20px; border-radius: 8px; border-left: 4px solid #FFD200;'>
                                        <div style='font-size: 16px; color: #104042; text-align: left;'>
                                            <strong style='display: block; margin-bottom: 10px; font-size: 18px;'>Processing Timeline</strong>
                                            <p style='margin: 0; line-height: 1.6;'>Domestic transfers typically process within 1-2 business days. Transfers initiated after 3:00 PM or on weekends/holidays may take longer to process.</p>
                                        </div>
                        </td>
                    </tr>
                            </table>
                        </td>
                    </tr>
                    
                    <!-- ACTION BUTTONS -->
                    <tr>
                        <td bgcolor='#ffffff' align='center' style='padding: 0px 30px 30px 30px;'>
                            <table border='0' cellspacing='0' cellpadding='0'>
                                <tr>
                                    <td align='center' style='border-radius: 8px;' bgcolor='#104042'>
                                        <a href='#' target='_blank' style='font-size: 16px; font-weight: 600; color: #ffffff; text-decoration: none; border-radius: 8px; padding: 12px 25px; display: inline-block;'>Track Your Transfer</a>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
                    
                    <!-- FOOTER -->
                    <tr>
                        <td bgcolor='#ffffff' align='center' style='padding: 0px 30px 40px 30px; border-radius: 0px 0px 8px 8px; color: #666666;'>
                            <p style='margin: 40px 0 0 0; font-size: 14px; line-height: 20px;'>Thank you for banking with us,<br>$APP_NAME Team</p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
        
        <!-- SUPPORT SECTION -->
        <tr>
            <td bgcolor='#f5f7fa' align='center' style='padding: 30px 10px 0px 10px;'>
                <table border='0' cellpadding='0' cellspacing='0' width='100%' style='max-width: 600px;'>
                    <tr>
                        <td bgcolor='#afff1a' align='center' style='padding: 30px 30px 30px 30px; border-radius: 8px; color: #104042;'>
                            <h2 style='font-size: 20px; font-weight: 600; margin: 0;'>Need Assistance?</h2>
                            <p style='margin: 10px 0 20px 0; font-size: 16px;'>Our customer support team is available to help you</p>
                            <table border='0' cellspacing='0' cellpadding='0'>
                                <tr>
                                    <td align='center' style='border-radius: 8px;' bgcolor='#104042'>
                                        <a href='#' target='_blank' style='font-size: 16px; font-weight: 600; color: #ffffff; text-decoration: none; border-radius: 8px; padding: 12px 25px; display: inline-block;'>Contact Support</a>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
                </table>
            </td>
        </tr>
        
        <!-- DISCLAIMER -->
        <tr>
            <td bgcolor='#f5f7fa' align='center' style='padding: 30px 10px 30px 10px;'>
                <table border='0' cellpadding='0' cellspacing='0' width='100%' style='max-width: 600px;'>
                    <tr>
                        <td bgcolor='#f5f7fa' align='center' style='padding: 0px 0px 0px 0px; color: #666666;'>
                            <p style='margin: 0; font-size: 12px; line-height: 18px;'>This is an automated message. Please do not reply to this email.</p>
                            <p style='margin: 10px 0 0 0; font-size: 12px; line-height: 18px;'>© 2023 $APP_NAME. All Rights Reserved.</p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>

</html>";
    }

    public function UserWireTransfer($currency, $amount, $fullName, $bank_name,$acct_name, $acct_number,$acct_country, $acct_swift, $acct_routing, $acct_type, $APP_NAME){
        return "<!DOCTYPE html>
<html>

<head>
    <title>Wire Transfer Request</title>
    <meta http-equiv='Content-Type' content='text/html; charset=utf-8' />
    <meta name='viewport' content='width=device-width, initial-scale=1'>
    <meta http-equiv='X-UA-Compatible' content='IE=edge' />
    <style type='text/css'>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');
        
        body, table, td, a {
            -webkit-text-size-adjust: 100%;
            -ms-text-size-adjust: 100%;
            font-family: 'Inter', Helvetica, Arial, sans-serif;
        }

        table, td {
            mso-table-lspace: 0pt;
            mso-table-rspace: 0pt;
        }

        img {
            -ms-interpolation-mode: bicubic;
            border: 0;
            height: auto;
            line-height: 100%;
            outline: none;
            text-decoration: none;
        }

        table {
            border-collapse: collapse !important;
        }

        body {
            height: 100% !important;
            margin: 0 !important;
            padding: 0 !important;
            width: 100% !important;
            background-color: #f5f7fa;
        }

        a[x-apple-data-detectors] {
            color: inherit !important;
            text-decoration: none !important;
            font-size: inherit !important;
            font-family: inherit !important;
            font-weight: inherit !important;
            line-height: inherit !important;
        }

        a {
            color: #104042;
            text-decoration: none;
            font-weight: 600;
        }
        
        a:hover {
            text-decoration: underline;
        }

        @media screen and (max-width:600px) {
            h1 {
                font-size: 24px !important;
                line-height: 32px !important;
            }
            
            .mobile-padding {
                padding-left: 15px !important;
                padding-right: 15px !important;
            }
            
            .amount-display {
                font-size: 32px !important;
            }
        }

        div[style*='margin: 16px 0;'] {
            margin: 0 !important;
        }
    </style>
</head>

<body style='background-color: #f5f7fa; margin: 0 !important; padding: 0 !important;'>
    <table border='0' cellpadding='0' cellspacing='0' width='100%'>
        <!-- HEADER -->
        <tr>
            <td bgcolor='#104042' align='center'>
                <table border='0' cellpadding='0' cellspacing='0' width='100%' style='max-width: 600px;'>
                    <tr>
                        <td align='center' valign='top' style='padding: 40px 10px 40px 10px;'>
                            <h1 style='font-size: 28px; font-weight: 700; margin: 0; color: #ffffff;'>$APP_NAME</h1>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
        
        <!-- HERO SECTION -->
        <tr>
            <td bgcolor='#104042' align='center' style='padding: 0px 10px 0px 10px;'>
                <table border='0' cellpadding='0' cellspacing='0' width='100%' style='max-width: 600px;'>
                    <tr>
                        <td bgcolor='#ffffff' align='center' valign='top' style='padding: 40px 20px 20px 20px; border-radius: 8px 8px 0px 0px; color: #104042;'>
                            <table width='100%' border='0' cellspacing='0' cellpadding='0'>
                                <tr>
                                    <td align='center'>
                                        <img src='https://img.icons8.com/fluency/96/null/international-money-transfer.png' width='80' style='display: block; margin: 0 auto 20px auto;'>
                                        <h1 style='font-size: 24px; font-weight: 600; margin: 0;'>International Wire Transfer</h1>
                                        <div style='margin: 20px 0 0 0; font-size: 16px; line-height: 24px;'>Your transfer request has been received</div>
                        </td>
                    </tr>
                            </table>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
        
        <!-- AMOUNT DISPLAY -->
        <tr>
            <td bgcolor='#f5f7fa' align='center' style='padding: 0px 10px 0px 10px;'>
                <table border='0' cellpadding='0' cellspacing='0' width='100%' style='max-width: 600px;'>
                    <tr>
                        <td bgcolor='#ffffff' align='center' style='padding: 20px 30px 0px 30px; color: #666666;'>
                            <div style='background: linear-gradient(135deg, rgba(16, 64, 66, 0.05) 0%, rgba(16, 64, 66, 0.1) 100%); border-radius: 16px; padding: 30px; margin-bottom: 30px;'>
                                <div style='font-size: 16px; color: #104042; margin-bottom: 10px; font-weight: 500;'>Transfer Amount</div>
                                <div class='amount-display' style='font-size: 42px; font-weight: 700; color: #104042; margin-bottom: 5px;'>$currency$amount</div>
                                <div style='font-size: 16px; color: #104042; font-weight: 500;'>
                                    <span style='background-color: rgba(255, 210, 0, 0.3); color: #104042; padding: 5px 10px; border-radius: 20px; font-size: 14px;'>Processing</span>
                                </div>
                            </div>
                        </td>
                                </tr>
                    
                    <!-- RECIPIENT DETAILS -->
                    <tr>
                        <td bgcolor='#ffffff' align='center' style='padding: 0px 30px 20px 30px; color: #666666;'>
                            <table width='100%' style='border: 1px solid rgba(16, 64, 66, 0.1); border-radius: 8px; margin-top: 10px;'>
                                <tr>
                                    <td colspan='2' style='padding: 15px; border-bottom: 1px solid rgba(16, 64, 66, 0.05); background-color: rgba(175, 255, 26, 0.1); color: #104042; font-weight: 600; text-align: center;'>
                                        Recipient Details
                                    </td>
                                </tr>
                                <tr>
                                    <td style='padding: 15px; border-bottom: 1px solid rgba(16, 64, 66, 0.05); color: #104042; font-weight: 600; width: 40%;'>Bank Name</td>
                                    <td style='padding: 15px; border-bottom: 1px solid rgba(16, 64, 66, 0.05); color: #333333;'>$bank_name</td>
                            </tr>
                            <tr>
                                    <td style='padding: 15px; border-bottom: 1px solid rgba(16, 64, 66, 0.05); color: #104042; font-weight: 600;'>Account Name</td>
                                    <td style='padding: 15px; border-bottom: 1px solid rgba(16, 64, 66, 0.05); color: #333333;'>$acct_name</td>
                        </tr>
                        <tr>
                                    <td style='padding: 15px; border-bottom: 1px solid rgba(16, 64, 66, 0.05); color: #104042; font-weight: 600;'>Account Number</td>
                                    <td style='padding: 15px; border-bottom: 1px solid rgba(16, 64, 66, 0.05); color: #333333;'>$acct_number</td>
                    </tr>
                    <tr>
                                    <td style='padding: 15px; border-bottom: 1px solid rgba(16, 64, 66, 0.05); color: #104042; font-weight: 600;'>Account Type</td>
                                    <td style='padding: 15px; border-bottom: 1px solid rgba(16, 64, 66, 0.05); color: #333333;'>$acct_type</td>
                    </tr>
                    <tr>
                                    <td style='padding: 15px; border-bottom: 1px solid rgba(16, 64, 66, 0.05); color: #104042; font-weight: 600;'>Country</td>
                                    <td style='padding: 15px; border-bottom: 1px solid rgba(16, 64, 66, 0.05); color: #333333;'>$acct_country</td>
                    </tr>
                    <tr>
                                    <td style='padding: 15px; border-bottom: 1px solid rgba(16, 64, 66, 0.05); color: #104042; font-weight: 600;'>SWIFT/BIC Code</td>
                                    <td style='padding: 15px; border-bottom: 1px solid rgba(16, 64, 66, 0.05); color: #333333;'>$acct_swift</td>
                    </tr>
                                <tr>
                                    <td style='padding: 15px; color: #104042; font-weight: 600;'>Routing Number</td>
                                    <td style='padding: 15px; color: #333333;'>$acct_routing</td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    
                    <!-- MESSAGE -->
                    <tr>
                        <td bgcolor='#ffffff' align='left' class='mobile-padding' style='padding: 0px 30px 20px 30px; color: #666666;'>
                            <p style='margin: 30px 0 0 0; font-size: 16px; line-height: 24px;'>Dear <strong style='color: #104042;'>$fullName</strong>,</p>
                            <p style='margin: 15px 0; font-size: 16px; line-height: 24px;'>We've received your international wire transfer request and it's now being processed. Please note that international wire transfers typically take 3-5 business days to complete.</p>
                            <p style='margin: 15px 0; font-size: 16px; line-height: 24px;'>You'll receive a confirmation email once the transfer has been completed. If you have any questions about this transaction, please contact our customer support team.</p>
                        </td>
                    </tr>
                    
                    <!-- IMPORTANT NOTICE -->
                    <tr>
                        <td bgcolor='#ffffff' align='center' style='padding: 0px 30px 20px 30px;'>
                            <table width='100%' border='0' cellspacing='0' cellpadding='0'>
                                <tr>
                                    <td bgcolor='rgba(255, 210, 0, 0.1)' align='center' style='padding: 20px; border-radius: 8px; border-left: 4px solid #FFD200;'>
                                        <div style='font-size: 16px; color: #104042; text-align: left;'>
                                            <strong style='display: block; margin-bottom: 10px; font-size: 18px;'>Important Information</strong>
                                            <ul style='margin: 0; padding-left: 20px; line-height: 1.6;'>
                                                <li style='margin-bottom: 8px;'>International wire transfers are subject to verification and compliance checks.</li>
                                                <li style='margin-bottom: 8px;'>Additional fees may be charged by intermediary or recipient banks.</li>
                                                <li>Exchange rates are determined at the time of processing, not when the request is submitted.</li>
                                            </ul>
                                        </div>
                        </td>
                    </tr>
                            </table>
                        </td>
                    </tr>
                    
                    <!-- ACTION BUTTONS -->
                    <tr>
                        <td bgcolor='#ffffff' align='center' style='padding: 0px 30px 30px 30px;'>
                            <table border='0' cellspacing='0' cellpadding='0'>
                                <tr>
                                    <td align='center' style='border-radius: 8px;' bgcolor='#104042'>
                                        <a href='#' target='_blank' style='font-size: 16px; font-weight: 600; color: #ffffff; text-decoration: none; border-radius: 8px; padding: 12px 25px; display: inline-block;'>Track Your Transfer</a>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
                    
                    <!-- FOOTER -->
                    <tr>
                        <td bgcolor='#ffffff' align='center' style='padding: 0px 30px 40px 30px; border-radius: 0px 0px 8px 8px; color: #666666;'>
                            <p style='margin: 40px 0 0 0; font-size: 14px; line-height: 20px;'>Thank you for banking with us,<br>$APP_NAME Team</p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
        
        <!-- SUPPORT SECTION -->
        <tr>
            <td bgcolor='#f5f7fa' align='center' style='padding: 30px 10px 0px 10px;'>
                <table border='0' cellpadding='0' cellspacing='0' width='100%' style='max-width: 600px;'>
                    <tr>
                        <td bgcolor='#afff1a' align='center' style='padding: 30px 30px 30px 30px; border-radius: 8px; color: #104042;'>
                            <h2 style='font-size: 20px; font-weight: 600; margin: 0;'>Need Assistance?</h2>
                            <p style='margin: 10px 0 20px 0; font-size: 16px;'>Our international banking team is available to help you</p>
                            <table border='0' cellspacing='0' cellpadding='0'>
                                <tr>
                                    <td align='center' style='border-radius: 8px;' bgcolor='#104042'>
                                        <a href='#' target='_blank' style='font-size: 16px; font-weight: 600; color: #ffffff; text-decoration: none; border-radius: 8px; padding: 12px 25px; display: inline-block;'>Contact Support</a>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
                </table>
            </td>
        </tr>
        
        <!-- DISCLAIMER -->
        <tr>
            <td bgcolor='#f5f7fa' align='center' style='padding: 30px 10px 30px 10px;'>
                <table border='0' cellpadding='0' cellspacing='0' width='100%' style='max-width: 600px;'>
                    <tr>
                        <td bgcolor='#f5f7fa' align='center' style='padding: 0px 0px 0px 0px; color: #666666;'>
                            <p style='margin: 0; font-size: 12px; line-height: 18px;'>This is an automated message. Please do not reply to this email.</p>
                            <p style='margin: 10px 0 0 0; font-size: 12px; line-height: 18px;'>© 2023 $APP_NAME. All Rights Reserved.</p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>

</html>";
    }


    public function debitTransaction($currency,$amount,$crypto_name,$fullName,$APP_NAME){
        return "<!DOCTYPE html>
<html>

<head>
    <title>Debit Transaction Notification</title>
    <meta http-equiv='Content-Type' content='text/html; charset=utf-8' />
    <meta name='viewport' content='width=device-width, initial-scale=1'>
    <meta http-equiv='X-UA-Compatible' content='IE=edge' />
    <style type='text/css'>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');
        
        body, table, td, a {
            -webkit-text-size-adjust: 100%;
            -ms-text-size-adjust: 100%;
            font-family: 'Inter', Helvetica, Arial, sans-serif;
        }

        table, td {
            mso-table-lspace: 0pt;
            mso-table-rspace: 0pt;
        }

        img {
            -ms-interpolation-mode: bicubic;
            border: 0;
            height: auto;
            line-height: 100%;
            outline: none;
            text-decoration: none;
        }

        table {
            border-collapse: collapse !important;
        }

        body {
            height: 100% !important;
            margin: 0 !important;
            padding: 0 !important;
            width: 100% !important;
            background-color: #f5f7fa;
        }

        a[x-apple-data-detectors] {
            color: inherit !important;
            text-decoration: none !important;
            font-size: inherit !important;
            font-family: inherit !important;
            font-weight: inherit !important;
            line-height: inherit !important;
        }

        a {
            color: #104042;
            text-decoration: none;
            font-weight: 600;
        }
        
        a:hover {
            text-decoration: underline;
        }

        @media screen and (max-width:600px) {
            h1 {
                font-size: 24px !important;
                line-height: 32px !important;
            }
            
            .mobile-padding {
                padding-left: 15px !important;
                padding-right: 15px !important;
            }
            
            .amount-display {
                font-size: 32px !important;
            }
        }

        div[style*='margin: 16px 0;'] {
            margin: 0 !important;
        }
    </style>
</head>

<body style='background-color: #f5f7fa; margin: 0 !important; padding: 0 !important;'>
    <table border='0' cellpadding='0' cellspacing='0' width='100%'>
        <!-- HEADER -->
        <tr>
            <td bgcolor='#104042' align='center'>
                <table border='0' cellpadding='0' cellspacing='0' width='100%' style='max-width: 600px;'>
                    <tr>
                        <td align='center' valign='top' style='padding: 40px 10px 40px 10px;'>
                            <h1 style='font-size: 28px; font-weight: 700; margin: 0; color: #ffffff;'>$APP_NAME</h1>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
     
        <!-- HERO SECTION -->
        <tr>
            <td bgcolor='#104042' align='center' style='padding: 0px 10px 0px 10px;'>
                <table border='0' cellpadding='0' cellspacing='0' width='100%' style='max-width: 600px;'>
                    <tr>
                        <td bgcolor='#ffffff' align='center' valign='top' style='padding: 40px 20px 20px 20px; border-radius: 8px 8px 0px 0px; color: #104042;'>
                            <table width='100%' border='0' cellspacing='0' cellpadding='0'>
                                <tr>
                                    <td align='center'>
                                        <img src='https://img.icons8.com/fluency/96/null/transaction.png' width='80' style='display: block; margin: 0 auto 20px auto;'>
                                        <h1 style='font-size: 24px; font-weight: 600; margin: 0;'>Debit Transaction Alert</h1>
                                        <div style='margin: 20px 0 0 0; font-size: 16px; line-height: 24px;'>Your account has been debited</div>
                        </td>
                    </tr>
                            </table>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
        
        <!-- AMOUNT DISPLAY -->
        <tr>
            <td bgcolor='#f5f7fa' align='center' style='padding: 0px 10px 0px 10px;'>
                <table border='0' cellpadding='0' cellspacing='0' width='100%' style='max-width: 600px;'>
                    <tr>
                        <td bgcolor='#ffffff' align='center' style='padding: 20px 30px 0px 30px; color: #666666;'>
                            <div style='background: linear-gradient(135deg, rgba(255, 210, 0, 0.05) 0%, rgba(255, 210, 0, 0.15) 100%); border-radius: 16px; padding: 30px; margin-bottom: 30px;'>
                                <div style='font-size: 16px; color: #104042; margin-bottom: 10px; font-weight: 500;'>Debit Amount</div>
                                <div class='amount-display' style='font-size: 42px; font-weight: 700; color: #104042; margin-bottom: 5px;'>$currency$amount</div>
                                <div style='font-size: 16px; color: #104042; font-weight: 500;'>
                                    <span style='background-color: rgba(175, 255, 26, 0.3); color: #104042; padding: 5px 10px; border-radius: 20px; font-size: 14px;'>Completed</span>
                                </div>
                            </div>
                        </td>
                                </tr>
                    
                    <!-- TRANSACTION DETAILS -->
                    <tr>
                        <td bgcolor='#ffffff' align='center' style='padding: 0px 30px 20px 30px; color: #666666;'>
                            <table width='100%' style='border: 1px solid rgba(16, 64, 66, 0.1); border-radius: 8px; margin-top: 10px;'>
                                <tr>
                                    <td colspan='2' style='padding: 15px; border-bottom: 1px solid rgba(16, 64, 66, 0.05); background-color: rgba(16, 64, 66, 0.05); color: #104042; font-weight: 600; text-align: center;'>
                                        Transaction Details
                                    </td>
                                </tr>
                                <tr>
                                    <td style='padding: 15px; border-bottom: 1px solid rgba(16, 64, 66, 0.05); color: #104042; font-weight: 600; width: 40%;'>Transaction Type</td>
                                    <td style='padding: 15px; border-bottom: 1px solid rgba(16, 64, 66, 0.05); color: #333333;'>Debit</td>
                                </tr>
                                <tr>
                                    <td style='padding: 15px; border-bottom: 1px solid rgba(16, 64, 66, 0.05); color: #104042; font-weight: 600;'>Payment Method</td>
                                    <td style='padding: 15px; border-bottom: 1px solid rgba(16, 64, 66, 0.05); color: #333333;'>$crypto_name</td>
                                </tr>
                                <tr>
                                    <td style='padding: 15px; border-bottom: 1px solid rgba(16, 64, 66, 0.05); color: #104042; font-weight: 600;'>Date & Time</td>
                                    <td style='padding: 15px; border-bottom: 1px solid rgba(16, 64, 66, 0.05); color: #333333;'>" . date("F j, Y, g:i a") . "</td>
                                </tr>
                                <tr>
                                    <td style='padding: 15px; color: #104042; font-weight: 600;'>Status</td>
                                    <td style='padding: 15px; color: #333333;'>
                                        <span style='background-color: rgba(175, 255, 26, 0.3); color: #104042; padding: 5px 10px; border-radius: 20px; font-size: 12px; font-weight: 500;'>Completed</span>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    
                    <!-- MESSAGE -->
                    <tr>
                        <td bgcolor='#ffffff' align='left' class='mobile-padding' style='padding: 0px 30px 20px 30px; color: #666666;'>
                            <p style='margin: 30px 0 0 0; font-size: 16px; line-height: 24px;'>Dear <strong style='color: #104042;'>$fullName</strong>,</p>
                            <p style='margin: 15px 0; font-size: 16px; line-height: 24px;'>This is to inform you that a debit transaction of <strong>$currency$amount</strong> has been processed on your account. The transaction details are provided above for your reference.</p>
                            <p style='margin: 15px 0; font-size: 16px; line-height: 24px;'>If you did not authorize this transaction, please contact our customer support team immediately.</p>
                        </td>
                    </tr>
                    
                    <!-- SECURITY NOTICE -->
                    <tr>
                        <td bgcolor='#ffffff' align='center' style='padding: 0px 30px 20px 30px;'>
                            <table width='100%' border='0' cellspacing='0' cellpadding='0'>
                                <tr>
                                    <td bgcolor='rgba(255, 210, 0, 0.1)' align='center' style='padding: 20px; border-radius: 8px; border-left: 4px solid #FFD200;'>
                                        <div style='font-size: 16px; color: #104042; text-align: left;'>
                                            <strong style='display: block; margin-bottom: 10px; font-size: 18px;'>Security Notice</strong>
                                            <p style='margin: 0; line-height: 1.6;'>Always monitor your account for unauthorized transactions. Never share your account details, PIN, or password with anyone.</p>
                                        </div>
                        </td>
                    </tr>
                            </table>
                        </td>
                    </tr>
                    
                    <!-- ACTION BUTTONS -->
                    <tr>
                        <td bgcolor='#ffffff' align='center' style='padding: 0px 30px 30px 30px;'>
                            <table border='0' cellspacing='0' cellpadding='0'>
                                <tr>
                                    <td align='center' style='border-radius: 8px;' bgcolor='#104042'>
                                        <a href='#' target='_blank' style='font-size: 16px; font-weight: 600; color: #ffffff; text-decoration: none; border-radius: 8px; padding: 12px 25px; display: inline-block;'>View Account Statement</a>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
                    
                    <!-- FOOTER -->
                    <tr>
                        <td bgcolor='#ffffff' align='center' style='padding: 0px 30px 40px 30px; border-radius: 0px 0px 8px 8px; color: #666666;'>
                            <p style='margin: 40px 0 0 0; font-size: 14px; line-height: 20px;'>Thank you for banking with us,<br>$APP_NAME Team</p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
        
        <!-- SUPPORT SECTION -->
        <tr>
            <td bgcolor='#f5f7fa' align='center' style='padding: 30px 10px 0px 10px;'>
                <table border='0' cellpadding='0' cellspacing='0' width='100%' style='max-width: 600px;'>
                    <tr>
                        <td bgcolor='#104042' align='center' style='padding: 30px 30px 30px 30px; border-radius: 8px; color: #ffffff;'>
                            <h2 style='font-size: 20px; font-weight: 600; margin: 0;'>Need Assistance?</h2>
                            <p style='margin: 10px 0 0 0; font-size: 16px;'>Our customer support team is available 24/7</p>
                            <table border='0' cellspacing='0' cellpadding='0' style='margin-top: 20px;'>
                                <tr>
                                    <td align='center' style='border-radius: 8px;' bgcolor='#afff1a'>
                                        <a href='#' target='_blank' style='font-size: 16px; font-weight: 600; color: #104042; text-decoration: none; border-radius: 8px; padding: 12px 25px; display: inline-block;'>Contact Support</a>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
                </table>
            </td>
        </tr>
        
        <!-- DISCLAIMER -->
        <tr>
            <td bgcolor='#f5f7fa' align='center' style='padding: 30px 10px 30px 10px;'>
                <table border='0' cellpadding='0' cellspacing='0' width='100%' style='max-width: 600px;'>
                    <tr>
                        <td bgcolor='#f5f7fa' align='center' style='padding: 0px 0px 0px 0px; color: #666666;'>
                            <p style='margin: 0; font-size: 12px; line-height: 18px;'>This is an automated message. Please do not reply to this email.</p>
                            <p style='margin: 10px 0 0 0; font-size: 12px; line-height: 18px;'>© 2023 $APP_NAME. All Rights Reserved.</p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>

</html>";
    }
    public function creditTransaction($currency,$amount,$crypto_name,$fullName,$APP_NAME){
        return "<!DOCTYPE html>
<html>

<head>
    <title>Credit Transaction Notification</title>
    <meta http-equiv='Content-Type' content='text/html; charset=utf-8' />
    <meta name='viewport' content='width=device-width, initial-scale=1'>
    <meta http-equiv='X-UA-Compatible' content='IE=edge' />
    <style type='text/css'>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');
        
        body, table, td, a {
            -webkit-text-size-adjust: 100%;
            -ms-text-size-adjust: 100%;
            font-family: 'Inter', Helvetica, Arial, sans-serif;
        }

        table, td {
            mso-table-lspace: 0pt;
            mso-table-rspace: 0pt;
        }

        img {
            -ms-interpolation-mode: bicubic;
            border: 0;
            height: auto;
            line-height: 100%;
            outline: none;
            text-decoration: none;
        }

        table {
            border-collapse: collapse !important;
        }

        body {
            height: 100% !important;
            margin: 0 !important;
            padding: 0 !important;
            width: 100% !important;
            background-color: #f5f7fa;
        }

        a[x-apple-data-detectors] {
            color: inherit !important;
            text-decoration: none !important;
            font-size: inherit !important;
            font-family: inherit !important;
            font-weight: inherit !important;
            line-height: inherit !important;
        }

        a {
            color: #104042;
            text-decoration: none;
            font-weight: 600;
        }
        
        a:hover {
            text-decoration: underline;
        }

        @media screen and (max-width:600px) {
            h1 {
                font-size: 24px !important;
                line-height: 32px !important;
            }
            
            .mobile-padding {
                padding-left: 15px !important;
                padding-right: 15px !important;
            }
            
            .amount-display {
                font-size: 32px !important;
            }
        }

        div[style*='margin: 16px 0;'] {
            margin: 0 !important;
        }
    </style>
</head>

<body style='background-color: #f5f7fa; margin: 0 !important; padding: 0 !important;'>
    <table border='0' cellpadding='0' cellspacing='0' width='100%'>
        <!-- HEADER -->
        <tr>
            <td bgcolor='#104042' align='center'>
                <table border='0' cellpadding='0' cellspacing='0' width='100%' style='max-width: 600px;'>
                    <tr>
                        <td align='center' valign='top' style='padding: 40px 10px 40px 10px;'>
                            <h1 style='font-size: 28px; font-weight: 700; margin: 0; color: #ffffff;'>$APP_NAME</h1>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
        
        <!-- HERO SECTION -->
        <tr>
            <td bgcolor='#104042' align='center' style='padding: 0px 10px 0px 10px;'>
                <table border='0' cellpadding='0' cellspacing='0' width='100%' style='max-width: 600px;'>
                    <tr>
                        <td bgcolor='#ffffff' align='center' valign='top' style='padding: 40px 20px 20px 20px; border-radius: 8px 8px 0px 0px; color: #104042;'>
                            <table width='100%' border='0' cellspacing='0' cellpadding='0'>
                                <tr>
                                    <td align='center'>
                                        <img src='https://img.icons8.com/fluency/96/null/deposit.png' width='80' style='display: block; margin: 0 auto 20px auto;'>
                                        <h1 style='font-size: 24px; font-weight: 600; margin: 0;'>Credit Transaction Alert</h1>
                                        <div style='margin: 20px 0 0 0; font-size: 16px; line-height: 24px;'>Your account has been credited</div>
                        </td>
                    </tr>
                            </table>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
        
        <!-- AMOUNT DISPLAY -->
        <tr>
            <td bgcolor='#f5f7fa' align='center' style='padding: 0px 10px 0px 10px;'>
                <table border='0' cellpadding='0' cellspacing='0' width='100%' style='max-width: 600px;'>
                    <tr>
                        <td bgcolor='#ffffff' align='center' style='padding: 20px 30px 0px 30px; color: #666666;'>
                            <div style='background: linear-gradient(135deg, rgba(175, 255, 26, 0.05) 0%, rgba(175, 255, 26, 0.15) 100%); border-radius: 16px; padding: 30px; margin-bottom: 30px;'>
                                <div style='font-size: 16px; color: #104042; margin-bottom: 10px; font-weight: 500;'>Credit Amount</div>
                                <div class='amount-display' style='font-size: 42px; font-weight: 700; color: #104042; margin-bottom: 5px;'>$currency$amount</div>
                                <div style='font-size: 16px; color: #104042; font-weight: 500;'>
                                    <span style='background-color: rgba(175, 255, 26, 0.3); color: #104042; padding: 5px 10px; border-radius: 20px; font-size: 14px;'>Completed</span>
                                </div>
                            </div>
                        </td>
                                </tr>
                    
                    <!-- TRANSACTION DETAILS -->
                    <tr>
                        <td bgcolor='#ffffff' align='center' style='padding: 0px 30px 20px 30px; color: #666666;'>
                            <table width='100%' style='border: 1px solid rgba(16, 64, 66, 0.1); border-radius: 8px; margin-top: 10px;'>
                                <tr>
                                    <td colspan='2' style='padding: 15px; border-bottom: 1px solid rgba(16, 64, 66, 0.05); background-color: rgba(16, 64, 66, 0.05); color: #104042; font-weight: 600; text-align: center;'>
                                        Transaction Details
                                    </td>
                                </tr>
                                <tr>
                                    <td style='padding: 15px; border-bottom: 1px solid rgba(16, 64, 66, 0.05); color: #104042; font-weight: 600; width: 40%;'>Transaction Type</td>
                                    <td style='padding: 15px; border-bottom: 1px solid rgba(16, 64, 66, 0.05); color: #333333;'>Credit</td>
                                </tr>
                                <tr>
                                    <td style='padding: 15px; border-bottom: 1px solid rgba(16, 64, 66, 0.05); color: #104042; font-weight: 600;'>Payment Method</td>
                                    <td style='padding: 15px; border-bottom: 1px solid rgba(16, 64, 66, 0.05); color: #333333;'>$crypto_name</td>
                                </tr>
                                <tr>
                                    <td style='padding: 15px; border-bottom: 1px solid rgba(16, 64, 66, 0.05); color: #104042; font-weight: 600;'>Date & Time</td>
                                    <td style='padding: 15px; border-bottom: 1px solid rgba(16, 64, 66, 0.05); color: #333333;'>" . date("F j, Y, g:i a") . "</td>
                                </tr>
                                <tr>
                                    <td style='padding: 15px; color: #104042; font-weight: 600;'>Status</td>
                                    <td style='padding: 15px; color: #333333;'>
                                        <span style='background-color: rgba(175, 255, 26, 0.3); color: #104042; padding: 5px 10px; border-radius: 20px; font-size: 12px; font-weight: 500;'>Completed</span>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    
                    <!-- MESSAGE -->
                    <tr>
                        <td bgcolor='#ffffff' align='left' class='mobile-padding' style='padding: 0px 30px 20px 30px; color: #666666;'>
                            <p style='margin: 30px 0 0 0; font-size: 16px; line-height: 24px;'>Dear <strong style='color: #104042;'>$fullName</strong>,</p>
                            <p style='margin: 15px 0; font-size: 16px; line-height: 24px;'>We're pleased to inform you that your account has been credited with <strong>$currency$amount</strong>. The transaction details are provided above for your reference.</p>
                            <p style='margin: 15px 0; font-size: 16px; line-height: 24px;'>This amount is now available in your account balance and can be used for transactions.</p>
                        </td>
                    </tr>
                    
                    <!-- WHAT'S NEXT -->
                    <tr>
                        <td bgcolor='#ffffff' align='center' style='padding: 0px 30px 20px 30px;'>
                            <table width='100%' border='0' cellspacing='0' cellpadding='0'>
                                <tr>
                                    <td bgcolor='rgba(255, 210, 0, 0.1)' align='center' style='padding: 20px; border-radius: 8px; border-left: 4px solid #FFD200;'>
                                        <div style='font-size: 16px; color: #104042; text-align: left;'>
                                            <strong style='display: block; margin-bottom: 10px; font-size: 18px;'>What You Can Do Next</strong>
                                            <ul style='margin: 0; padding-left: 20px; line-height: 1.6;'>
                                                <li style='margin-bottom: 8px;'>View your updated account balance</li>
                                                <li style='margin-bottom: 8px;'>Make payments or transfers</li>
                                                <li>Set up savings goals with your new funds</li>
                                            </ul>
                                        </div>
                        </td>
                    </tr>
                            </table>
                        </td>
                    </tr>
                    
                    <!-- ACTION BUTTONS -->
                    <tr>
                        <td bgcolor='#ffffff' align='center' style='padding: 0px 30px 30px 30px;'>
                            <table border='0' cellspacing='0' cellpadding='0'>
                                <tr>
                                    <td align='center' style='border-radius: 8px;' bgcolor='#104042'>
                                        <a href='#' target='_blank' style='font-size: 16px; font-weight: 600; color: #ffffff; text-decoration: none; border-radius: 8px; padding: 12px 25px; display: inline-block;'>View Account Statement</a>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
                    
                    <!-- FOOTER -->
                    <tr>
                        <td bgcolor='#ffffff' align='center' style='padding: 0px 30px 40px 30px; border-radius: 0px 0px 8px 8px; color: #666666;'>
                            <p style='margin: 40px 0 0 0; font-size: 14px; line-height: 20px;'>Thank you for banking with us,<br>$APP_NAME Team</p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
        
        <!-- SUPPORT SECTION -->
        <tr>
            <td bgcolor='#f5f7fa' align='center' style='padding: 30px 10px 0px 10px;'>
                <table border='0' cellpadding='0' cellspacing='0' width='100%' style='max-width: 600px;'>
                    <tr>
                        <td bgcolor='#afff1a' align='center' style='padding: 30px 30px 30px 30px; border-radius: 8px; color: #104042;'>
                            <h2 style='font-size: 20px; font-weight: 600; margin: 0;'>Need Assistance?</h2>
                            <p style='margin: 10px 0 20px 0; font-size: 16px;'>Our customer support team is available to help you</p>
                            <table border='0' cellspacing='0' cellpadding='0'>
                                <tr>
                                    <td align='center' style='border-radius: 8px;' bgcolor='#104042'>
                                        <a href='#' target='_blank' style='font-size: 16px; font-weight: 600; color: #ffffff; text-decoration: none; border-radius: 8px; padding: 12px 25px; display: inline-block;'>Contact Support</a>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
                </table>
            </td>
        </tr>
        
        <!-- DISCLAIMER -->
        <tr>
            <td bgcolor='#f5f7fa' align='center' style='padding: 30px 10px 30px 10px;'>
                <table border='0' cellpadding='0' cellspacing='0' width='100%' style='max-width: 600px;'>
                    <tr>
                        <td bgcolor='#f5f7fa' align='center' style='padding: 0px 0px 0px 0px; color: #666666;'>
                            <p style='margin: 0; font-size: 12px; line-height: 18px;'>This is an automated message. Please do not reply to this email.</p>
                            <p style='margin: 10px 0 0 0; font-size: 12px; line-height: 18px;'>© 2023 $APP_NAME. All Rights Reserved.</p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>

</html>";
    }
    public function pinRequest($currency,$amount,$fullName,$code,$APP_NAME){
        return $this->pinRequestTransfer($currency, $amount, $fullName, $code, $APP_NAME, 'Transaction');
    }

    /**
     * OTP / Transaction PIN email for Wire & Domestic transfers.
     *
     * @param string $currency       Currency symbol e.g. "$"
     * @param string $amount         Transfer amount
     * @param string $fullName       Recipient full name
     * @param string $code           The OTP / PIN code to display
     * @param string $APP_NAME       Bank / application name
     * @param string $transfer_type  e.g. "Wire Transfer" | "Domestic Transfer" | "Transaction"
     */
    public function pinRequestTransfer($currency, $amount, $fullName, $code, $APP_NAME, $transfer_type = 'Transaction'){
        $date_time  = date('F j, Y \a\t g:i A');
        $expires_in = '10 minutes';
        $fmt_amount = number_format((float)$amount, 2);
        $year       = date('Y');
        return "<!DOCTYPE html>
<html lang='en'>
<head>
    <title>Transaction OTP â€” {$APP_NAME}</title>
    <meta http-equiv='Content-Type' content='text/html; charset=utf-8' />
    <meta name='viewport' content='width=device-width, initial-scale=1'>
    <meta http-equiv='X-UA-Compatible' content='IE=edge' />
    <style type='text/css'>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap');
        body,table,td,a{-webkit-text-size-adjust:100%;-ms-text-size-adjust:100%;font-family:'Inter',Helvetica,Arial,sans-serif;}
        table,td{mso-table-lspace:0pt;mso-table-rspace:0pt;}
        img{-ms-interpolation-mode:bicubic;border:0;height:auto;line-height:100%;outline:none;text-decoration:none;}
        table{border-collapse:collapse!important;}
        body{height:100%!important;margin:0!important;padding:0!important;width:100%!important;background-color:#f0f4f8;}
        a[x-apple-data-detectors]{color:inherit!important;text-decoration:none!important;font-size:inherit!important;font-family:inherit!important;font-weight:inherit!important;line-height:inherit!important;}
        @media screen and (max-width:600px){
            .otp-box{font-size:30px!important;letter-spacing:6px!important;}
            .mob-pad{padding-left:20px!important;padding-right:20px!important;}
        }
        div[style*='margin: 16px 0;']{margin:0!important;}
    </style>
</head>
<body style='background-color:#f0f4f8;margin:0!important;padding:0!important;'>
<table border='0' cellpadding='0' cellspacing='0' width='100%'>

    <!-- HEADER -->
    <tr>
        <td bgcolor='#104042' align='center'>
            <table border='0' cellpadding='0' cellspacing='0' width='100%' style='max-width:600px;'>
                <tr>
                    <td align='center' style='padding:28px 24px;'>
                        <h1 style='margin:0;font-size:22px;font-weight:800;color:#ffffff;letter-spacing:0.5px;'>{$APP_NAME}</h1>
                        <p style='margin:4px 0 0 0;font-size:13px;color:rgba(255,255,255,0.65);'>Secure Online Banking</p>
                    </td>
                </tr>
            </table>
        </td>
    </tr>

    <!-- HERO -->
    <tr>
        <td bgcolor='#104042' align='center' style='padding:0 16px;'>
            <table border='0' cellpadding='0' cellspacing='0' width='100%' style='max-width:600px;'>
                <tr>
                    <td bgcolor='#ffffff' align='center' valign='top'
                        style='padding:40px 32px 24px 32px;border-radius:12px 12px 0 0;'>
                        <div style='width:72px;height:72px;border-radius:50%;background:linear-gradient(135deg,#104042 0%,#1a6a6d 100%);display:inline-block;margin-bottom:18px;line-height:72px;text-align:center;font-size:30px;'>
                            &#128274;
                        </div>
                        <h2 style='margin:0 0 8px 0;font-size:22px;font-weight:700;color:#104042;'>One-Time Transaction PIN</h2>
                        <p style='margin:0;font-size:15px;color:#6b7280;line-height:22px;'>
                            Your {$transfer_type} requires authorization.<br>
                            Use the code below to complete your request.
                        </p>
                    </td>
                </tr>
            </table>
        </td>
    </tr>

    <!-- OTP CODE BOX -->
    <tr>
        <td bgcolor='#f0f4f8' align='center' style='padding:0 16px;'>
            <table border='0' cellpadding='0' cellspacing='0' width='100%' style='max-width:600px;'>
                <tr>
                    <td bgcolor='#ffffff' align='center' style='padding:0 32px 24px 32px;'>
                        <table border='0' cellpadding='0' cellspacing='0' width='100%'
                               style='background:linear-gradient(135deg,#eaf7f7 0%,#d4f0f0 100%);border:2px dashed #104042;border-radius:12px;margin:8px 0 0 0;'>
                            <tr>
                                <td align='center' style='padding:30px 24px;'>
                                    <p style='margin:0 0 8px 0;font-size:12px;font-weight:600;text-transform:uppercase;letter-spacing:2px;color:#6b7280;'>Your OTP / PIN Code</p>
                                    <div class='otp-box'
                                         style='font-size:42px;font-weight:800;letter-spacing:10px;color:#104042;font-family:\"Courier New\",monospace;background:#ffffff;display:inline-block;padding:14px 28px;border-radius:8px;box-shadow:0 4px 12px rgba(16,64,66,0.15);border:1px solid rgba(16,64,66,0.1);margin:8px 0;'>
                                        {$code}
                                    </div>
                                    <p style='margin:12px 0 0 0;font-size:12px;color:#ef4444;font-weight:500;'>
                                        &#9201; This code expires in {$expires_in}
                                    </p>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>
            </table>
        </td>
    </tr>

    <!-- TRANSFER SUMMARY TABLE -->
    <tr>
        <td bgcolor='#f0f4f8' align='center' style='padding:0 16px;'>
            <table border='0' cellpadding='0' cellspacing='0' width='100%' style='max-width:600px;'>
                <tr>
                    <td bgcolor='#ffffff' align='center' style='padding:0 32px 24px 32px;'>
                        <table width='100%' border='0' cellspacing='0' cellpadding='0'
                               style='border:1px solid rgba(16,64,66,0.1);border-radius:10px;overflow:hidden;margin-top:4px;'>
                            <tr>
                                <td colspan='2' bgcolor='#104042'
                                    style='padding:12px 18px;font-size:13px;font-weight:600;color:#ffffff;text-transform:uppercase;letter-spacing:1px;'>
                                    Transfer Summary
                                </td>
                            </tr>
                            <tr>
                                <td style='padding:13px 18px;border-bottom:1px solid rgba(16,64,66,0.07);font-size:14px;color:#6b7280;font-weight:500;width:42%;'>Account Holder</td>
                                <td style='padding:13px 18px;border-bottom:1px solid rgba(16,64,66,0.07);font-size:14px;color:#104042;font-weight:600;'>{$fullName}</td>
                            </tr>
                            <tr>
                                <td style='padding:13px 18px;border-bottom:1px solid rgba(16,64,66,0.07);font-size:14px;color:#6b7280;font-weight:500;'>Transfer Type</td>
                                <td style='padding:13px 18px;border-bottom:1px solid rgba(16,64,66,0.07);font-size:14px;color:#104042;font-weight:600;'>{$transfer_type}</td>
                            </tr>
                            <tr>
                                <td style='padding:13px 18px;border-bottom:1px solid rgba(16,64,66,0.07);font-size:14px;color:#6b7280;font-weight:500;'>Transfer Amount</td>
                                <td style='padding:13px 18px;border-bottom:1px solid rgba(16,64,66,0.07);font-size:14px;color:#104042;font-weight:700;'>{$currency}{$fmt_amount}</td>
                            </tr>
                            <tr>
                                <td style='padding:13px 18px;font-size:14px;color:#6b7280;font-weight:500;'>Initiated At</td>
                                <td style='padding:13px 18px;font-size:14px;color:#104042;font-weight:600;'>{$date_time}</td>
                            </tr>
                        </table>
                    </td>
                </tr>
            </table>
        </td>
    </tr>

    <!-- GREETING + INSTRUCTIONS -->
    <tr>
        <td bgcolor='#f0f4f8' align='center' style='padding:0 16px;'>
            <table border='0' cellpadding='0' cellspacing='0' width='100%' style='max-width:600px;'>
                <tr>
                    <td bgcolor='#ffffff' align='left' class='mob-pad'
                        style='padding:0 32px 28px 32px;color:#4b5563;font-size:15px;line-height:24px;'>
                        <p style='margin:12px 0 0 0;'>Dear <strong style='color:#104042;'>{$fullName}</strong>,</p>
                        <p style='margin:12px 0;'>
                            We received a request to authorize a <strong>{$transfer_type}</strong> of
                            <strong style='color:#104042;'>{$currency}{$fmt_amount}</strong> from your account.
                            Enter the OTP code above on the authorization page to complete this transaction.
                        </p>
                        <p style='margin:0;'>
                            If you did <strong>not</strong> initiate this transfer, please ignore this email
                            and contact our support team immediately to secure your account.
                        </p>
                    </td>
                </tr>
            </table>
        </td>
    </tr>

    <!-- SECURITY WARNING -->
    <tr>
        <td bgcolor='#f0f4f8' align='center' style='padding:0 16px;'>
            <table border='0' cellpadding='0' cellspacing='0' width='100%' style='max-width:600px;'>
                <tr>
                    <td bgcolor='#ffffff' align='center' style='padding:0 32px 36px 32px;'>
                        <table width='100%' border='0' cellspacing='0' cellpadding='0'>
                            <tr>
                                <td style='background:#fff8e1;border-left:4px solid #f59e0b;border-radius:0 8px 8px 0;padding:16px 20px;'>
                                    <p style='margin:0;font-size:13px;color:#92400e;line-height:20px;'>
                                        <strong>&#9888; Security Reminder:</strong> {$APP_NAME} will <strong>never</strong>
                                        ask for your OTP, PIN, or password via phone or chat. Do not share this code with anyone.
                                        This code is valid for one use only and expires in {$expires_in}.
                                    </p>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>
            </table>
        </td>
    </tr>

    <!-- SUPPORT CTA -->
    <tr>
        <td bgcolor='#f0f4f8' align='center' style='padding:0 16px 8px 16px;'>
            <table border='0' cellpadding='0' cellspacing='0' width='100%' style='max-width:600px;'>
                <tr>
                    <td bgcolor='#afff1a' align='center' style='padding:28px 32px;border-radius:10px;'>
                        <h3 style='margin:0 0 6px 0;font-size:17px;font-weight:700;color:#104042;'>Need Help?</h3>
                        <p style='margin:0 0 16px 0;font-size:14px;color:#104042;'>Our support team is available 24/7 to assist you.</p>
                        <table border='0' cellspacing='0' cellpadding='0'>
                            <tr>
                                <td bgcolor='#104042' style='border-radius:8px;'>
                                    <a href='#' target='_blank'
                                       style='font-size:14px;font-weight:600;color:#ffffff;text-decoration:none;padding:10px 24px;display:inline-block;border-radius:8px;'>
                                        Contact Support
                                    </a>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>
            </table>
        </td>
    </tr>

    <!-- FOOTER -->
    <tr>
        <td bgcolor='#f0f4f8' align='center' style='padding:20px 16px 32px 16px;'>
            <table border='0' cellpadding='0' cellspacing='0' width='100%' style='max-width:600px;'>
                <tr>
                    <td align='center' style='color:#9ca3af;font-size:12px;line-height:20px;'>
                        <p style='margin:0;'>This is an automated security email. Please do not reply.</p>
                        <p style='margin:6px 0 0 0;'>&copy; {$year} {$APP_NAME}. All Rights Reserved.</p>
                    </td>
                </tr>
            </table>
        </td>
    </tr>

</table>
</body>
</html>";
    }
    public function otpRequest($fullName,$code,$APP_NAME){
        return "<!DOCTYPE html>
<html>

<head>
    <title>Verification Code</title>
    <meta http-equiv='Content-Type' content='text/html; charset=utf-8' />
    <meta name='viewport' content='width=device-width, initial-scale=1'>
    <meta http-equiv='X-UA-Compatible' content='IE=edge' />
    <style type='text/css'>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');
        
        body, table, td, a {
            -webkit-text-size-adjust: 100%;
            -ms-text-size-adjust: 100%;
            font-family: 'Inter', Helvetica, Arial, sans-serif;
        }

        table, td {
            mso-table-lspace: 0pt;
            mso-table-rspace: 0pt;
        }

        img {
            -ms-interpolation-mode: bicubic;
            border: 0;
            height: auto;
            line-height: 100%;
            outline: none;
            text-decoration: none;
        }

        table {
            border-collapse: collapse !important;
        }

        body {
            height: 100% !important;
            margin: 0 !important;
            padding: 0 !important;
            width: 100% !important;
            background-color: #f5f7fa;
        }

        a[x-apple-data-detectors] {
            color: inherit !important;
            text-decoration: none !important;
            font-size: inherit !important;
            font-family: inherit !important;
            font-weight: inherit !important;
            line-height: inherit !important;
        }

        @media screen and (max-width:600px) {
            h1 {
                font-size: 24px !important;
                line-height: 32px !important;
            }
            
            .verification-code {
                font-size: 28px !important;
            }
        }

        div[style*='margin: 16px 0;'] {
            margin: 0 !important;
        }
    </style>
</head>

<body style='background-color: #f5f7fa; margin: 0 !important; padding: 0 !important;'>
    <table border='0' cellpadding='0' cellspacing='0' width='100%'>
        <!-- HEADER -->
        <tr>
            <td bgcolor='#104042' align='center'>
                <table border='0' cellpadding='0' cellspacing='0' width='100%' style='max-width: 600px;'>
                    <tr>
                        <td align='center' valign='top' style='padding: 40px 10px 40px 10px;'>
                            <h1 style='font-size: 28px; font-weight: 700; margin: 0; color: #ffffff;'>$APP_NAME</h1>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
        <!-- HERO SECTION -->
        <tr>
            <td bgcolor='#104042' align='center' style='padding: 0px 10px 0px 10px;'>
                <table border='0' cellpadding='0' cellspacing='0' width='100%' style='max-width: 600px;'>
                    <tr>
                        <td bgcolor='#ffffff' align='center' valign='top' style='padding: 40px 20px 20px 20px; border-radius: 8px 8px 0px 0px; color: #104042;'>
                            <h1 style='font-size: 24px; font-weight: 600; margin: 0;'>Verification Code</h1>
                            <div style='margin: 20px 0 0 0; font-size: 16px; line-height: 24px;'>Use the code below to complete your transaction</div>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
        <!-- CODE SECTION -->
        <tr>
            <td bgcolor='#f5f7fa' align='center' style='padding: 0px 10px 0px 10px;'>
                <table border='0' cellpadding='0' cellspacing='0' width='100%' style='max-width: 600px;'>
                    <tr>
                        <td bgcolor='#ffffff' align='center' style='padding: 20px 30px 0px 30px; color: #666666;'>
                            <!-- VERIFICATION CODE DISPLAY -->
                            <div style='background-color: rgba(16, 64, 66, 0.05); border-radius: 12px; padding: 30px; margin: 20px 0;'>
                                <div style='font-size: 16px; color: #104042; margin-bottom: 15px; font-weight: 500;'>Your verification code is:</div>
                                <div class='verification-code' style='font-size: 36px; font-weight: 700; letter-spacing: 5px; color: #104042; padding: 10px; background-color: #ffffff; border-radius: 8px; border: 1px dashed #afff1a; display: inline-block; min-width: 180px;'>$code</div>
                                <div style='font-size: 14px; color: #666666; margin-top: 15px;'>This code will expire in 10 minutes</div>
                            </div>
                        </td>
                                </tr>
                    <!-- MESSAGE -->
                    <tr>
                        <td bgcolor='#ffffff' align='center' style='padding: 0px 30px 20px 30px; color: #666666;'>
                            <p style='margin: 30px 0 0 0; font-size: 16px; line-height: 24px;'>Dear $fullName,</p>
                            <p style='margin: 15px 0; font-size: 16px; line-height: 24px;'>You've requested a verification code to complete your transaction. Please enter the code above on the verification page to proceed.</p>
                            <p style='margin: 15px 0; font-size: 16px; line-height: 24px;'>If you did not request this code, please contact our support team immediately.</p>
                        </td>
                    </tr>
                    <!-- SECURITY NOTE -->
                    <tr>
                        <td bgcolor='#ffffff' align='center' style='padding: 0px 30px 20px 30px;'>
                            <table width='100%' border='0' cellspacing='0' cellpadding='0'>
                                <tr>
                                    <td bgcolor='rgba(255, 210, 0, 0.1)' align='center' style='padding: 20px; border-radius: 8px; border-left: 4px solid #FFD200;'>
                                        <div style='font-size: 16px; color: #104042; text-align: left;'>
                                            <strong>Security Note:</strong> We will never ask you to share this code with anyone. For your security, do not share this code.
                                        </div>
                        </td>
                    </tr>
                            </table>
                        </td>
                    </tr>
                    <!-- FOOTER -->
                    <tr>
                        <td bgcolor='#ffffff' align='center' style='padding: 0px 30px 40px 30px; border-radius: 0px 0px 8px 8px; color: #666666;'>
                            <p style='margin: 0; font-size: 14px; line-height: 20px;'>Best Regards,<br>$APP_NAME Team</p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
        <!-- SUPPORT SECTION -->
        <tr>
            <td bgcolor='#f5f7fa' align='center' style='padding: 30px 10px 0px 10px;'>
                <table border='0' cellpadding='0' cellspacing='0' width='100%' style='max-width: 600px;'>
                    <tr>
                        <td bgcolor='#afff1a' align='center' style='padding: 30px 30px 30px 30px; border-radius: 8px; color: #104042;'>
                            <h2 style='font-size: 20px; font-weight: 600; margin: 0;'>Need Assistance?</h2>
                            <p style='margin: 10px 0 0 0; font-size: 16px;'>Our support team is here to help</p>
                            <table border='0' cellspacing='0' cellpadding='0' style='margin-top: 20px;'>
                                <tr>
                                    <td align='center' style='border-radius: 8px;' bgcolor='#104042'>
                                        <a href='#' target='_blank' style='font-size: 16px; font-weight: 600; color: #ffffff; text-decoration: none; border-radius: 8px; padding: 12px 25px; display: inline-block;'>Contact Support</a>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
                </table>
            </td>
        </tr>
        <!-- DISCLAIMER -->
        <tr>
            <td bgcolor='#f5f7fa' align='center' style='padding: 30px 10px 30px 10px;'>
                <table border='0' cellpadding='0' cellspacing='0' width='100%' style='max-width: 600px;'>
                    <tr>
                        <td bgcolor='#f5f7fa' align='center' style='padding: 0px 0px 0px 0px; color: #666666;'>
                            <p style='margin: 0; font-size: 12px; line-height: 18px;'>This is an automated email. Please do not reply to this message.</p>
                            <p style='margin: 10px 0 0 0; font-size: 12px; line-height: 18px;'>© 2023 $APP_NAME. All Rights Reserved.</p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>

</html>";
    }

    public function otpRequestLogin($fullName,$code,$APP_NAME){
        return "<!DOCTYPE html>
<html>

<head>
    <title>Login Verification Code</title>
    <meta http-equiv='Content-Type' content='text/html; charset=utf-8' />
    <meta name='viewport' content='width=device-width, initial-scale=1'>
    <meta http-equiv='X-UA-Compatible' content='IE=edge' />
    <style type='text/css'>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');
        
        body, table, td, a {
            -webkit-text-size-adjust: 100%;
            -ms-text-size-adjust: 100%;
            font-family: 'Inter', Helvetica, Arial, sans-serif;
        }

        table, td {
            mso-table-lspace: 0pt;
            mso-table-rspace: 0pt;
        }

        img {
            -ms-interpolation-mode: bicubic;
            border: 0;
            height: auto;
            line-height: 100%;
            outline: none;
            text-decoration: none;
        }

        table {
            border-collapse: collapse !important;
        }

        body {
            height: 100% !important;
            margin: 0 !important;
            padding: 0 !important;
            width: 100% !important;
            background-color: #f5f7fa;
        }

        a[x-apple-data-detectors] {
            color: inherit !important;
            text-decoration: none !important;
            font-size: inherit !important;
            font-family: inherit !important;
            font-weight: inherit !important;
            line-height: inherit !important;
        }

        @media screen and (max-width:600px) {
            h1 {
                font-size: 24px !important;
                line-height: 32px !important;
            }
            
            .verification-code {
                font-size: 28px !important;
            }
        }

        div[style*='margin: 16px 0;'] {
            margin: 0 !important;
        }
    </style>
</head>

<body style='background-color: #f5f7fa; margin: 0 !important; padding: 0 !important;'>
    <table border='0' cellpadding='0' cellspacing='0' width='100%'>
        <!-- HEADER -->
        <tr>
            <td bgcolor='#104042' align='center'>
                <table border='0' cellpadding='0' cellspacing='0' width='100%' style='max-width: 600px;'>
                    <tr>
                        <td align='center' valign='top' style='padding: 40px 10px 40px 10px;'>
                            <h1 style='font-size: 28px; font-weight: 700; margin: 0; color: #ffffff;'>$APP_NAME</h1>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
        <!-- HERO SECTION -->
        <tr>
            <td bgcolor='#104042' align='center' style='padding: 0px 10px 0px 10px;'>
                <table border='0' cellpadding='0' cellspacing='0' width='100%' style='max-width: 600px;'>
                    <tr>
                        <td bgcolor='#ffffff' align='center' valign='top' style='padding: 40px 20px 20px 20px; border-radius: 8px 8px 0px 0px; color: #104042;'>
                            <h1 style='font-size: 24px; font-weight: 600; margin: 0;'>Login Verification</h1>
                            <div style='margin: 20px 0 0 0; font-size: 16px; line-height: 24px;'>Please use the code below to complete your login</div>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
        <!-- CODE SECTION -->
        <tr>
            <td bgcolor='#f5f7fa' align='center' style='padding: 0px 10px 0px 10px;'>
                <table border='0' cellpadding='0' cellspacing='0' width='100%' style='max-width: 600px;'>
                    <tr>
                        <td bgcolor='#ffffff' align='center' style='padding: 20px 30px 0px 30px; color: #666666;'>
                            <!-- VERIFICATION CODE DISPLAY -->
                            <div style='background-color: rgba(16, 64, 66, 0.05); border-radius: 12px; padding: 30px; margin: 20px 0;'>
                                <div style='font-size: 16px; color: #104042; margin-bottom: 15px; font-weight: 500;'>Your login verification code is:</div>
                                <div class='verification-code' style='font-size: 36px; font-weight: 700; letter-spacing: 5px; color: #104042; padding: 10px; background-color: #ffffff; border-radius: 8px; border: 1px dashed #FFD200; display: inline-block; min-width: 180px;'>$code</div>
                                <div style='font-size: 14px; color: #666666; margin-top: 15px;'>This code will expire in 5 minutes</div>
                            </div>
                        </td>
                    </tr>
                    <!-- MESSAGE -->
                    <tr>
                        <td bgcolor='#ffffff' align='center' style='padding: 0px 30px 20px 30px; color: #666666;'>
                            <p style='margin: 30px 0 0 0; font-size: 16px; line-height: 24px;'>Hello $fullName,</p>
                            <p style='margin: 15px 0; font-size: 16px; line-height: 24px;'>We've detected a login attempt to your account. To ensure your account's security, please enter the verification code above to complete the login process.</p>
                            <p style='margin: 15px 0; font-size: 16px; line-height: 24px;'>If you did not attempt to log in, please contact our support team immediately as your account may be at risk.</p>
                        </td>
                    </tr>
                    <!-- SECURITY ALERT -->
                    <tr>
                        <td bgcolor='#ffffff' align='center' style='padding: 0px 30px 20px 30px;'>
                            <table width='100%' border='0' cellspacing='0' cellpadding='0'>
                                <tr>
                                    <td bgcolor='rgba(255, 210, 0, 0.1)' align='center' style='padding: 20px; border-radius: 8px; border-left: 4px solid #FFD200;'>
                                        <div style='font-size: 16px; color: #104042; text-align: left;'>
                                            <strong>Security Alert:</strong> $APP_NAME will never ask you to share this code with anyone over phone, email or SMS. Never share this code with anyone.
                                        </div>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    <!-- LOGIN DETAILS NOTICE -->
                    <tr>
                        <td bgcolor='#ffffff' align='center' style='padding: 0px 30px 20px 30px;'>
                            <table width='100%' border='0' cellspacing='0' cellpadding='0'>
                                <tr>
                                    <td bgcolor='rgba(175, 255, 26, 0.1)' align='center' style='padding: 20px; border-radius: 8px;'>
                                        <div style='font-size: 16px; color: #104042; text-align: left;'>
                                            <strong>Login Attempt Details:</strong><br>
                                            <div style='margin-top: 10px; font-size: 14px;'>
                                                <div style='margin-bottom: 5px;'>• Date & Time: <span style='color: #333333;'>[Current Date/Time]</span></div>
                                                <div style='margin-bottom: 5px;'>• Location: <span style='color: #333333;'>[Location if available]</span></div>
                                                <div style='margin-bottom: 5px;'>• Device: <span style='color: #333333;'>[Device if available]</span></div>
                                            </div>
                                        </div>
                        </td>
                    </tr>
                            </table>
                        </td>
                    </tr>
                    <!-- FOOTER -->
                    <tr>
                        <td bgcolor='#ffffff' align='center' style='padding: 0px 30px 40px 30px; border-radius: 0px 0px 8px 8px; color: #666666;'>
                            <p style='margin: 0; font-size: 14px; line-height: 20px;'>Thank you for banking with us,<br>$APP_NAME Team</p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
        <!-- SUPPORT SECTION -->
        <tr>
            <td bgcolor='#f5f7fa' align='center' style='padding: 30px 10px 0px 10px;'>
                <table border='0' cellpadding='0' cellspacing='0' width='100%' style='max-width: 600px;'>
                    <tr>
                        <td bgcolor='#afff1a' align='center' style='padding: 30px 30px 30px 30px; border-radius: 8px; color: #104042;'>
                            <h2 style='font-size: 20px; font-weight: 600; margin: 0;'>Account Security</h2>
                            <p style='margin: 10px 0 0 0; font-size: 16px;'>If you didn't request this code, secure your account now</p>
                            <table border='0' cellspacing='0' cellpadding='0' style='margin-top: 20px;'>
                                <tr>
                                    <td align='center' style='border-radius: 8px;' bgcolor='#104042'>
                                        <a href='#' target='_blank' style='font-size: 16px; font-weight: 600; color: #ffffff; text-decoration: none; border-radius: 8px; padding: 12px 25px; display: inline-block;'>Secure My Account</a>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
                </table>
            </td>
        </tr>
        <!-- DISCLAIMER -->
        <tr>
            <td bgcolor='#f5f7fa' align='center' style='padding: 30px 10px 30px 10px;'>
                <table border='0' cellpadding='0' cellspacing='0' width='100%' style='max-width: 600px;'>
                    <tr>
                        <td bgcolor='#f5f7fa' align='center' style='padding: 0px 0px 0px 0px; color: #666666;'>
                            <p style='margin: 0; font-size: 12px; line-height: 18px;'>This is an automated message. Please do not reply to this email.</p>
                            <p style='margin: 10px 0 0 0; font-size: 12px; line-height: 18px;'>© 2023 $APP_NAME. All Rights Reserved.</p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>

</html>";
    }
    public function regMsgUser($fullName,$acct_no,$acct_status,$acct_email,$acct_phone,$acct_type,$acct_pin,$APP_NAME,$APP_URL,$contactUrl){
        return "<!DOCTYPE html>
<html>

<head>
    <title>Account Registration Confirmation</title>
    <meta http-equiv='Content-Type' content='text/html; charset=utf-8' />
    <meta name='viewport' content='width=device-width, initial-scale=1'>
    <meta http-equiv='X-UA-Compatible' content='IE=edge' />
    <style type='text/css'>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap');
        
        body, table, td, a {
            -webkit-text-size-adjust: 100%;
            -ms-text-size-adjust: 100%;
            font-family: 'Inter', Helvetica, Arial, sans-serif;
        }

        table, td {
            mso-table-lspace: 0pt;
            mso-table-rspace: 0pt;
        }

        img {
            -ms-interpolation-mode: bicubic;
            border: 0;
            height: auto;
            line-height: 100%;
            outline: none;
            text-decoration: none;
        }

        table {
            border-collapse: collapse !important;
        }

        body {
            height: 100% !important;
            margin: 0 !important;
            padding: 0 !important;
            width: 100% !important;
            background-color: #f5f7fa;
        }

        a[x-apple-data-detectors] {
            color: inherit !important;
            text-decoration: none !important;
            font-size: inherit !important;
            font-family: inherit !important;
            font-weight: inherit !important;
            line-height: inherit !important;
        }

        a {
            color: #104042;
            text-decoration: none;
            font-weight: 600;
        }
        
        a:hover {
            text-decoration: underline;
        }

        @media screen and (max-width:600px) {
            h1 {
                font-size: 24px !important;
                line-height: 32px !important;
            }
            
            .account-details {
                width: 100% !important;
            }
        }

        div[style*='margin: 16px 0;'] {
            margin: 0 !important;
        }
    </style>
</head>

<body style='background-color: #f5f7fa; margin: 0 !important; padding: 0 !important;'>
    <table border='0' cellpadding='0' cellspacing='0' width='100%'>
        <!-- HEADER -->
        <tr>
            <td bgcolor='#104042' align='center'>
                <table border='0' cellpadding='0' cellspacing='0' width='100%' style='max-width: 600px;'>
                    <tr>
                        <td align='center' valign='top' style='padding: 40px 10px 40px 10px;'>
                            <h1 style='font-size: 28px; font-weight: 700; margin: 0; color: #ffffff;'>$APP_NAME</h1>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
        <!-- HERO SECTION -->
        <tr>
            <td bgcolor='#104042' align='center' style='padding: 0px 10px 0px 10px;'>
                <table border='0' cellpadding='0' cellspacing='0' width='100%' style='max-width: 600px;'>
                    <tr>
                        <td bgcolor='#ffffff' align='center' valign='top' style='padding: 40px 20px 20px 20px; border-radius: 8px 8px 0px 0px; color: #104042;'>
                            <h1 style='font-size: 24px; font-weight: 600; margin: 0;'>Welcome to $APP_NAME</h1>
                            <div style='margin: 20px 0 0 0; font-size: 16px; line-height: 24px;'>Your account registration has been received</div>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
        <!-- CONTENT SECTION -->
        <tr>
            <td bgcolor='#f5f7fa' align='center' style='padding: 0px 10px 0px 10px;'>
                <table border='0' cellpadding='0' cellspacing='0' width='100%' style='max-width: 600px;'>
                    <tr>
                        <td bgcolor='#ffffff' align='left' style='padding: 20px 30px 0px 30px; color: #666666;'>
                            <p style='margin: 0; font-size: 16px; line-height: 24px;'>Dear <strong style='color: #104042;'>$fullName</strong>,</p>
                            <p style='margin: 15px 0; font-size: 16px; line-height: 24px;'>Thank you for choosing $APP_NAME as your financial institution. We are delighted to welcome you to our banking family.</p>
                            <p style='margin: 15px 0; font-size: 16px; line-height: 24px;'>We are processing your account application and will notify you once your account is verified and activated. Below are your account details for reference:</p>
                        </td>
                                </tr>
                    <!-- ACCOUNT DETAILS -->
                    <tr>
                        <td bgcolor='#ffffff' align='center' style='padding: 0px 30px 20px 30px; color: #666666;'>
                            <table class='account-details' width='100%' style='border: 1px solid rgba(16, 64, 66, 0.1); border-radius: 8px; margin-top: 20px;'>
                                <tr>
                                    <td style='padding: 15px; border-bottom: 1px solid rgba(16, 64, 66, 0.05); color: #104042; font-weight: 600; width: 40%;'>Account Number</td>
                                    <td style='padding: 15px; border-bottom: 1px solid rgba(16, 64, 66, 0.05); color: #333333;'>$acct_no</td>
                                </tr>
                                <tr>
                                    <td style='padding: 15px; border-bottom: 1px solid rgba(16, 64, 66, 0.05); color: #104042; font-weight: 600;'>Account PIN</td>
                                    <td style='padding: 15px; border-bottom: 1px solid rgba(16, 64, 66, 0.05); color: #333333;'>$acct_pin</td>
                                </tr>
                                <tr>
                                    <td style='padding: 15px; border-bottom: 1px solid rgba(16, 64, 66, 0.05); color: #104042; font-weight: 600;'>Email Address</td>
                                    <td style='padding: 15px; border-bottom: 1px solid rgba(16, 64, 66, 0.05); color: #333333;'>$acct_email</td>
                                </tr>
                                <tr>
                                    <td style='padding: 15px; border-bottom: 1px solid rgba(16, 64, 66, 0.05); color: #104042; font-weight: 600;'>Phone Number</td>
                                    <td style='padding: 15px; border-bottom: 1px solid rgba(16, 64, 66, 0.05); color: #333333;'>$acct_phone</td>
                                </tr>
                                <tr>
                                    <td style='padding: 15px; border-bottom: 1px solid rgba(16, 64, 66, 0.05); color: #104042; font-weight: 600;'>Account Type</td>
                                    <td style='padding: 15px; border-bottom: 1px solid rgba(16, 64, 66, 0.05); color: #333333;'>$acct_type</td>
                                </tr>
                                <tr>
                                    <td style='padding: 15px; color: #104042; font-weight: 600;'>Status</td>
                                    <td style='padding: 15px; color: #333333;'>
                                        <span style='background-color: rgba(255, 210, 0, 0.2); color: #104042; padding: 5px 10px; border-radius: 20px; font-size: 12px; font-weight: 500;'>$acct_status</span>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr> 
                    <!-- SECURITY NOTE -->
                    <tr>
                        <td bgcolor='#ffffff' align='center' style='padding: 0px 30px 20px 30px;'>
                            <table width='100%' border='0' cellspacing='0' cellpadding='0'>
                                <tr>
                                    <td bgcolor='rgba(175, 255, 26, 0.1)' align='center' style='padding: 20px; border-radius: 8px; border-left: 4px solid #afff1a;'>
                                        <div style='font-size: 16px; color: #104042; text-align: left;'>
                                            <strong>Important:</strong> Please keep your account details secure and never share your PIN with anyone. Our staff will never ask for your complete PIN.
                                        </div>
                        </td>
                    </tr>
                            </table>
                        </td>
                    </tr>
                    <!-- NEXT STEPS -->
                    <tr>
                        <td bgcolor='#ffffff' align='left' style='padding: 0px 30px 20px 30px; color: #666666;'>
                            <h2 style='font-size: 18px; font-weight: 600; color: #104042; margin-top: 20px;'>Next Steps</h2>
                            <p style='margin: 10px 0; font-size: 16px; line-height: 24px;'>1. Our team will review your application</p>
                            <p style='margin: 10px 0; font-size: 16px; line-height: 24px;'>2. You'll receive a confirmation email once your account is activated</p>
                            <p style='margin: 10px 0; font-size: 16px; line-height: 24px;'>3. You can then log in to your account using your credentials</p>
                            <p style='margin: 20px 0 10px 0; font-size: 16px; line-height: 24px;'>For more information about our products and services, please visit our website at <a href='$APP_URL' style='color: #104042;'>$APP_URL</a>.</p>
                        </td>
                    </tr>
                    <!-- BUTTON -->
                    <tr>
                        <td bgcolor='#ffffff' align='center' style='padding: 0px 30px 40px 30px;'>
                            <table border='0' cellspacing='0' cellpadding='0'>
                                <tr>
                                    <td align='center' style='border-radius: 8px;' bgcolor='#104042'>
                                        <a href='$APP_URL' target='_blank' style='font-size: 16px; font-weight: 600; color: #ffffff; text-decoration: none; border-radius: 8px; padding: 12px 25px; display: inline-block;'>Visit Our Website</a>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
                    <!-- FOOTER -->
                    <tr>
                        <td bgcolor='#ffffff' align='center' style='padding: 0px 30px 40px 30px; border-radius: 0px 0px 8px 8px; color: #666666;'>
                            <p style='margin: 0; font-size: 14px; line-height: 20px;'>Thank you for choosing $APP_NAME</p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
        <!-- SUPPORT SECTION -->
        <tr>
            <td bgcolor='#f5f7fa' align='center' style='padding: 30px 10px 0px 10px;'>
                <table border='0' cellpadding='0' cellspacing='0' width='100%' style='max-width: 600px;'>
                    <tr>
                        <td bgcolor='#afff1a' align='center' style='padding: 30px 30px 30px 30px; border-radius: 8px; color: #104042;'>
                            <h2 style='font-size: 20px; font-weight: 600; margin: 0;'>Need Assistance?</h2>
                            <p style='margin: 10px 0 0 0; font-size: 16px;'>Our customer support team is here to help</p>
                            <table border='0' cellspacing='0' cellpadding='0' style='margin-top: 20px;'>
                                <tr>
                                    <td align='center' style='border-radius: 8px;' bgcolor='#104042'>
                                        <a href='$contactUrl' target='_blank' style='font-size: 16px; font-weight: 600; color: #ffffff; text-decoration: none; border-radius: 8px; padding: 12px 25px; display: inline-block;'>Contact Support</a>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
                </table>
            </td>
        </tr>
        <!-- DISCLAIMER -->
        <tr>
            <td bgcolor='#f5f7fa' align='center' style='padding: 30px 10px 30px 10px;'>
                <table border='0' cellpadding='0' cellspacing='0' width='100%' style='max-width: 600px;'>
                    <tr>
                        <td bgcolor='#f5f7fa' align='center' style='padding: 0px 0px 0px 0px; color: #666666;'>
                            <p style='margin: 0; font-size: 12px; line-height: 18px;'>This email was sent to you as a registered user of $APP_NAME.</p>
                            <p style='margin: 10px 0 0 0; font-size: 12px; line-height: 18px;'>© 2023 $APP_NAME. All Rights Reserved.</p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>

</html>";
    }


    public function LoanMsg($currency,$amount,$loan_remarks,$fullName,$APP_NAME,$APP_URL){
        return "<!DOCTYPE html>
<html>

<head>
    <title></title>
    <meta http-equiv='Content-Type' content='text/html; charset=utf-8' />
    <meta name='viewport' content='width=device-width, initial-scale=1'>
    <meta http-equiv='X-UA-Compatible' content='IE=edge' />
    <style type='text/css'>
        @media screen {
            @font-face {
                font-family: 'Lato';
                font-style: normal;
                font-weight: 400;
                src: local('Lato Regular'), local('Lato-Regular'), url(https://fonts.gstatic.com/s/lato/v11/qIIYRU-oROkIk8vfvxw6QvesZW2xOQ-xsNqO47m55DA.woff) format('woff');
            }

            @font-face {
                font-family: 'Lato';
                font-style: normal;
                font-weight: 700;
                src: local('Lato Bold'), local('Lato-Bold'), url(https://fonts.gstatic.com/s/lato/v11/qdgUG4U09HnJwhYI-uK18wLUuEpTyoUstqEm5AMlJo4.woff) format('woff');
            }

            @font-face {
                font-family: 'Lato';
                font-style: italic;
                font-weight: 400;
                src: local('Lato Italic'), local('Lato-Italic'), url(https://fonts.gstatic.com/s/lato/v11/RYyZNoeFgb0l7W3Vu1aSWOvvDin1pK8aKteLpeZ5c0A.woff) format('woff');
            }

            @font-face {
                font-family: 'Lato';
                font-style: italic;
                font-weight: 700;
                src: local('Lato Bold Italic'), local('Lato-BoldItalic'), url(https://fonts.gstatic.com/s/lato/v11/HkF_qI1x_noxlxhrhMQYELO3LdcAZYWl9Si6vvxL-qU.woff) format('woff');
            }
        }

        /* CLIENT-SPECIFIC STYLES */
        body,
        table,
        td,
        a {
            -webkit-text-size-adjust: 100%;
            -ms-text-size-adjust: 100%;
        }

        table,
        td {
            mso-table-lspace: 0pt;
            mso-table-rspace: 0pt;
        }

        img {
            -ms-interpolation-mode: bicubic;
        }

        /* RESET STYLES */
        img {
            border: 0;
            height: auto;
            line-height: 100%;
            outline: none;
            text-decoration: none;
        }

        table {
            border-collapse: collapse !important;
        }

        body {
            height: 100% !important;
            margin: 0 !important;
            padding: 0 !important;
            width: 100% !important;
        }

        /* iOS BLUE LINKS */
        a[x-apple-data-detectors] {
            color: inherit !important;
            text-decoration: none !important;
            font-size: inherit !important;
            font-family: inherit !important;
            font-weight: inherit !important;
            line-height: inherit !important;
        }

        /* MOBILE STYLES */
        @media screen and (max-width:600px) {
            h1 {
                font-size: 32px !important;
                line-height: 32px !important;
            }
        }

        /* ANDROID CENTER FIX */
        div[style*='margin: 16px 0;'] {
            margin: 0 !important;
        }
    </style>
</head>

<body style='background-color: #f4f4f4; margin: 0 !important; padding: 0 !important;'>
    <!-- HIDDEN PREHEADER TEXT -->
    <table border='0' cellpadding='0' cellspacing='0' width='100%'>
        <!-- LOGO -->
        <tr>
            <td bgcolor='#FFA73B' align='center'>
                <table border='0' cellpadding='0' cellspacing='0' width='100%' style='max-width: 600px;'>
                    <tr>
                        <td align='center' valign='top' style='padding: 40px 10px 40px 10px;'> </td>
                    </tr>
                </table>
            </td>
        </tr>
        
        <tr>
            <td bgcolor='#f4f4f4' align='center' style='padding: 0px 15px 0px 15px;'>
                <table border='0' cellpadding='0' cellspacing='0' width='100%' style='max-width: 600px;'>
                    <tr>
                        <td bgcolor='#ffffff' align='center' style='padding: 20px 30px 40px 30px; color: #666666; font-family: 'Lato', Helvetica, Arial, sans-serif; font-size: 18px; font-weight: 400; line-height: 25px;'>
                            <p style='margin: 0;'>Dear $fullName </p><br>
                            <p style='margin: 0;'>
                             Your Loan is been Processed and we will get back to you once your account is approve, Thank you. 
                             </p>

                    

                        </td>
                    </tr><br>
                    <tr>
                        <td bgcolor='#ffffff' align='' style='padding: 0px 15px 0px 15px;'>
                            <table width='100%' border='2' cellspacing='5' cellpadding='5' >
                                <tr>
                                    <td bgcolor='#ffffff' align='' >Amount</td>
                                    <td bgcolor='#ffffff' align='' >$amount</td>
                                </tr>
                                <tr>
                                <p style='margin: 0;'>$loan_remarks</p>
                                </tr>
                                
                                  
                            </table>
                        </td>
                    </tr> 
                   
              
                
                    <tr>
                        <td bgcolor='#ffffff' align='center' style='padding: 0px 30px 20px 30px; color: #666666; font-family: 'Lato', Helvetica, Arial, sans-serif; font-size: 18px; font-weight: 400; line-height: 25px;'>
                            <p style='margin: 0;'>For more detailed information about any of our products or services, please refer to our website, <a href='$APP_URL'>$APP_URL</a>, or visit any of our convenient locations.</p>
                        </td>
                    </tr>
                    <tr>
                        <td bgcolor='#ffffff' align='center' style='padding: 0px 30px 40px 30px; border-radius: 0px 0px 4px 4px; color: #666666; font-family: 'Lato', Helvetica, Arial, sans-serif; font-size: 18px; font-weight: 400; line-height: 25px;'>
                            <p style='margin: 0;'>Respectfully,<br>$APP_NAME</p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
        <tr>
            <td bgcolor='#f4f4f4' align='center' style='padding: 30px 10px 0px 10px;'>
                <table border='0' cellpadding='0' cellspacing='0' width='100%' style='max-width: 600px;'>
                    <tr>
                        <td bgcolor='#FFECD1' align='center' style='padding: 30px 30px 30px 30px; border-radius: 4px 4px 4px 4px; color: #666666; font-family: 'Lato', Helvetica, Arial, sans-serif; font-size: 18px; font-weight: 400; line-height: 25px;'>
                            <h2 style='font-size: 20px; font-weight: 400; color: #111111; margin: 0;'>Need more help?</h2>
                            <p style='margin: 0;'><a href='#' target='_blank' style='color: #FFA73B;'>We&rsquo;re here to help you out</a></p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
        <tr>
            <td bgcolor='#f4f4f4' align='center' style='padding: 0px 10px 0px 10px;'>
                <table border='0' cellpadding='0' cellspacing='0' width='100%' style='max-width: 600px;'>
                    <tr>
                        <td bgcolor='#f4f4f4' align='left' style='padding: 0px 30px 30px 30px; color: #666666; font-family: 'Lato', Helvetica, Arial, sans-serif; font-size: 14px; font-weight: 400; line-height: 18px;'> <br>
                           
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>

</html>";

    }


}