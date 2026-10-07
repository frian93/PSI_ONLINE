<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Account Registration</title>
</head>

<body style="margin: 0; padding: 0; background-color: #f4f6f8; font-family: Arial, Helvetica, sans-serif; color: #212529;">

    <table width="100%" cellpadding="0" cellspacing="0" border="0" style="background-color: #f4f6f8; padding: 40px 15px;">
        <tr>
            <td align="center">

                <!-- Main Container -->
                <table width="600" cellpadding="0" cellspacing="0" border="0"
                    style="max-width: 600px; width: 100%; background-color: #ffffff; border-radius: 10px; overflow: hidden;">

                    <!-- Header -->
                    <tr>
                        <td style="padding: 28px 35px; text-align: left;">

                            <div style="font-size: 22px; font-weight: bold; color: #ffffff;">
                                {{ config('app.name') }}
                            </div>

                            <div style="font-size: 13px; color: #dbeafe; margin-top: 5px;">
                                Account Registration
                            </div>

                        </td>
                    </tr>

                    <!-- Content -->
                    <tr>
                        <td style="padding: 40px 35px;">

                            <h2 style="margin: 0 0 15px 0; font-size: 24px; color: #212529;">
                                Welcome, {{ $name }}!
                            </h2>

                            <p style="margin: 0 0 20px 0; font-size: 15px; line-height: 1.7; color: #555;">
                                Your account has been successfully created in
                                <strong>{{ config('app.name') }}</strong>.
                            </p>

                            <p style="margin: 0 0 25px 0; font-size: 15px; line-height: 1.7; color: #555;">
                                You may now use your registered credentials to access
                                the system.
                            </p>

                            <!-- Account Information -->
                            <table width="100%" cellpadding="0" cellspacing="0" border="0"
                                style="background-color: #f8f9fa; border: 1px solid #e9ecef; border-radius: 8px;">

                                <tr>
                                    <td colspan="2" style="padding: 18px 20px 10px 20px;">

                                        <strong style="font-size: 14px; color: #343a40;">
                                            Account Information
                                        </strong>

                                    </td>
                                </tr>

                                <tr>
                                    <td width="35%"
                                        style="padding: 8px 20px; font-size: 14px; color: #6c757d;">
                                        Name
                                    </td>

                                    <td style="padding: 8px 20px; font-size: 14px; color: #212529;">
                                        {{ $name }}
                                    </td>
                                </tr>

                                <tr>
                                    <td
                                        style="padding: 8px 20px 18px 20px; font-size: 14px; color: #6c757d;">
                                        Email
                                    </td>

                                    <td
                                        style="padding: 8px 20px 18px 20px; font-size: 14px; color: #212529;">
                                        {{ $email }}
                                    </td>
                                </tr>

                                <tr>
                                    <td
                                        style="padding: 8px 20px 18px 20px; font-size: 14px; color: #6c757d;">
                                        Password
                                    </td>

                                    <td
                                        style="padding: 8px 20px 18px 20px; font-size: 14px; color: #212529;">
                                        {{ $password }}
                                    </td>
                                </tr>

                            </table>

                            <!-- Login Button -->
                            <table cellpadding="0" cellspacing="0" border="0" style="margin-top: 30px;">
                                <tr>
                                    <td align="center" style="border-radius: 6px;">

                                        <a href="{{ url('/login') }}"
                                            style="display: inline-block; padding: 12px 24px; font-size: 14px; font-weight: bold; color: #ffffff; text-decoration: none;">
                                            Login to Your Account
                                        </a>

                                    </td>
                                </tr>
                            </table>

                            <p style="margin: 30px 0 0 0; font-size: 13px; line-height: 1.6; color: #6c757d;">
                                If you did not request this account or believe this email
                                was sent to you by mistake, please contact your system
                                administrator.
                            </p>

                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td style="background-color: #f8f9fa; padding: 20px 35px; border-top: 1px solid #e9ecef;">

                            <p style="margin: 0; font-size: 12px; line-height: 1.6; color: #6c757d; text-align: center;">
                                This is an automated message from
                                <strong>{{ config('app.name') }}</strong>.
                                Please do not reply directly to this email.
                            </p>

                            <p style="margin: 8px 0 0 0; font-size: 12px; color: #adb5bd; text-align: center;">
                                &copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.
                            </p>

                        </td>
                    </tr>

                </table>

            </td>
        </tr>
    </table>

</body>

</html>