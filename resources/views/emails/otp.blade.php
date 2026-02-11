<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>OTP Verification</title>
</head>

<body style="margin:0; padding:0; background-color:#e2e3e5; font-family:Arial, sans-serif;">

    <table width="100%" cellpadding="0" cellspacing="0">
        <tr>
            <td align="center" style="padding:20px;">

                <!-- MAIN CARD -->
                <table width="500" cellpadding="0" cellspacing="0" style="background:#ffffff; border-radius:6px; overflow:hidden;">

                    <!-- HEADER -->
                    <tr>
                        <td style="background:#272A3D; padding:15px; text-align:center;">
                            <h2 style="color:#ffffff; margin:0;">Job Portal Account For {{$type}}</h2>
                        </td>
                    </tr>

                    <!-- BODY -->
                    <tr>
                        <td style="padding:25px; text-align:center; color:#333;">

                            <p style="font-size:16px; margin-bottom:10px;">
                                Your OTP Code is
                            </p>

                            <!-- OTP BOX -->
                            <div style="
                                display:inline-block;
                                padding:12px 25px;
                                font-size:24px;
                                letter-spacing:5px;
                                background:#23C0E9;
                                color:#ffffff;
                                border-radius:4px;
                                font-weight:bold;
                            ">
                                {{ $otp }}
                            </div>

                            <p style="margin-top:20px; font-size:14px; color:#666;">
                                This OTP is valid for <b>2 minutes</b>.
                            </p>

                        </td>
                    </tr>

                    <!-- FOOTER -->
                    <tr>
                        <td style="background:#f4f4f4; padding:12px; text-align:center; font-size:12px; color:#888;">
                            © {{ date('Y') }} Job Portal. All rights reserved.
                        </td>
                    </tr>

                </table>

            </td>
        </tr>
    </table>

</body>
</html>
