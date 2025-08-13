<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <title>Novo cadastro</title>
</head>
<body style="background-color: #f5f5f5;" leftmargin="0" marginwidth="0" topmargin="0" marginheight="0" offset="0">
    <div id="wrapper" style="background-color: #f5f5f5; margin: 0; padding: 70px 0 70px 0; -webkit-text-size-adjust: none !important; width: 100%;">
        <table border="0" cellpadding="0" cellspacing="0" height="100%" width="100%">
            <tr>
                <td align="center" valign="top">
                    <div id="template_header_image">
                        <p style="margin-top: 0;margin-bottom: 30px;"><img src="{{ env('APP_URL')}}/images/logo_excel.png" alt="Excel Solutions" width="250" style="border: none; display: inline; font-size: 14px; font-weight: bold; height: auto; line-height: 100%; outline: none; text-decoration: none; text-transform: capitalize;"></p>
                    </div>
                    <table border="0" cellpadding="0" cellspacing="0" width="600" id="template_container" style="box-shadow: 0 1px 17px rgb(0 0 0 / 6%) !important; background-color: #fff; border: 1px solid #dcdcdc; border-radius: 17px !important; overflow:hidden;">
                        <tr>
                            <td align="center" valign="top">
                                <!-- Body -->
                                <table border="0" cellpadding="0" cellspacing="0" width="600" id="template_body">
                                    <tr>
                                        <td valign="top" id="body_content" style="background-color:#fff;border-radius: 17px 17px 0 0!important;">
                                            <!-- Content -->
                                            <table border="0" cellpadding="20" cellspacing="0" width="100%">
                                                <tr>
                                                    <td colspan="2" valign="top" style="padding: 48px;width: 100%;">
                                                        <div id="body_content_inner" style='color: #737373; font-family: "Helvetica Neue", Helvetica, Roboto, Arial, sans-serif; font-size: 14px; line-height: 150%; text-align: left;'>
                                                            <p style="margin: 0 0 7px; font-size: 1.4rem; text-align: center;line-height: 27px; color: #262b33;">
                                                                Novo cadastro de lead em: <b style="color:#00B973;">{{ $type }}</b>
                                                            </p>
                                                        </div>
                                                    </td>
                                                </tr>

                                                <tr>
                                                    <td valign="top" style="font-family:Helvetica, Roboto, Arial, sans-serif;padding: 0 48px 20px 48px;">
                                                        <p style="margin-bottom: 10px;margin-top:0;font-size: 1.3rem;">
                                                            <b>
                                                                <span style="color: #3b3b3b;">Nome</span>
                                                            </b>
                                                        </p>
                                                    </td>
                                                    <td valign="top" style="font-family:Helvetica, Roboto, Arial, sans-serif;padding: 0 48px 20px 48px;">
                                                        <p style="margin-bottom: 25px;margin-top:0;font-size: 1.1rem;">
                                                            <span style="color: #3b3b3b;">{{ $form['name'] }}</span>
                                                        </p>
                                                    </td>
                                                </tr>

                                                <tr>
                                                    <td valign="top" style="font-family:Helvetica, Roboto, Arial, sans-serif;padding: 0 48px 20px 48px;">
                                                        <p style="margin-bottom: 10px;margin-top:0;font-size: 1.3rem;">
                                                            <b>
                                                                <span style="color: #3b3b3b;">E-mail</span>
                                                            </b>
                                                        </p>
                                                    </td>
                                                    <td valign="top" style="font-family:Helvetica, Roboto, Arial, sans-serif;padding: 0 48px 20px 48px;">
                                                        <p style="margin-bottom: 25px;margin-top:0;font-size: 1.1rem;">
                                                            <span style="color: #3b3b3b;">{{ $form['email'] }}</span>
                                                        </p>
                                                    </td>
                                                </tr>

                                                <tr>
                                                    <td valign="top" style="font-family:Helvetica, Roboto, Arial, sans-serif;padding: 0 48px 20px 48px;">
                                                        <p style="margin-bottom: 10px;margin-top:0;font-size: 1.3rem;">
                                                            <b>
                                                                <span style="color: #3b3b3b;">Telefone</span>
                                                            </b>
                                                        </p>
                                                    </td>
                                                    <td valign="top" style="font-family:Helvetica, Roboto, Arial, sans-serif;padding: 0 48px 20px 48px;">
                                                        <p style="margin-bottom: 25px;margin-top:0;font-size: 1.1rem;">
                                                            <span style="color: #3b3b3b;">{{ $form['phone'] }}</span>
                                                        </p>
                                                    </td>
                                                </tr>

                                                <tr>
                                                    <td valign="top" style="font-family:Helvetica, Roboto, Arial, sans-serif;padding: 0 48px 20px 48px;">
                                                        <p style="margin-bottom: 10px;margin-top:0;font-size: 1.3rem;">
                                                            <b>
                                                                <span style="color: #3b3b3b;">Preferência de contato via</span>
                                                            </b>
                                                        </p>
                                                    </td>
                                                    <td valign="top" style="font-family:Helvetica, Roboto, Arial, sans-serif;padding: 0 48px 20px 48px;">
                                                        <p style="margin-bottom: 25px;margin-top:0;font-size: 1.1rem;">
                                                            <span style="color: #3b3b3b;">{{ $form['contact_via'] }}</span>
                                                        </p>
                                                    </td>
                                                </tr>

                                                @if($type == 'Help Es')
                                                <tr>
                                                    <td colspan="2" valign="top" style="font-family:Helvetica, Roboto, Arial, sans-serif;padding: 0 48px 20px 48px;">
                                                        <p style="margin-bottom: 10px;margin-top:0;font-size: 1.3rem;">
                                                            <b>
                                                                <span style="color: #3b3b3b;">Problema</span>
                                                            </b>
                                                        </p>
                                                        <p style="margin-bottom: 25px;margin-top:0;font-size: 1.1rem;">
                                                            <span style="color: #3b3b3b;">{{ $form['problem'] }}</span>
                                                        </p>
                                                    </td>
                                                </tr>
                                                @else
                                                <tr>
                                                    <td valign="top" style="font-family:Helvetica, Roboto, Arial, sans-serif;padding: 0 48px 20px 48px;">
                                                        <p style="margin-bottom: 10px;margin-top:0;font-size: 1.3rem;">
                                                            <b>
                                                                <span style="color: #3b3b3b;">Área de Atuação</span>
                                                            </b>
                                                        </p>
                                                    </td>
                                                    <td valign="top" style="font-family:Helvetica, Roboto, Arial, sans-serif;padding: 0 48px 20px 48px;">
                                                        <p style="margin-bottom: 25px;margin-top:0;font-size: 1.1rem;">
                                                            <span style="color: #3b3b3b;">{{ $form['role'] }}</span>
                                                        </p>
                                                    </td>
                                                </tr>
                                                @endif

                                                @if(isset($form['message']))
                                                <tr>
                                                    <td colspan="2" valign="top" style="font-family:Helvetica, Roboto, Arial, sans-serif;padding: 0 48px 20px 48px;">
                                                        <p style="margin-bottom: 10px;margin-top:0;font-size: 1.3rem;">
                                                            <b>
                                                                <span style="color: #3b3b3b;">Mensagem</span>
                                                            </b>
                                                        </p>
                                                        <p style="margin-bottom: 25px;margin-top:0;font-size: 1.1rem;">
                                                            <span style="color: #3b3b3b;">{{ $form['message'] }}</span>
                                                        </p>
                                                    </td>
                                                </tr>
                                                @endif
                                                <!-- <tr>

                                                </tr> -->
                                            </table>

                                            <!-- End Content -->
                                        </td>
                                    </tr>
                                </table>

                                <!-- End Body -->
                            </td>
                        </tr>
                        <tr>
                            <td align="center" valign="top">
                                <!-- Footer -->
                                <table border="0" cellpadding="0" cellspacing="0" width="100%" id="template_footer">
                                    <tr>
                                        <td>
                                            <table cellspacing="0" cellpadding="0" border="0" width="100%" align="center">
                                                <tbody>
                                                    <tr>
                                                        <td style="padding-right:20px;background:#00B973; height: 60px; text-align: right;border-radius: 0 0 17px 17px;">
                                                            <p style="font-family:verdana;font-size:16px; font-style:normal;color:#ffffff;text-decoration:none;margin:0;">
                                                                <strong>Excel Solutions</strong>
                                                            </p>
                                                        </td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </td>
                                    </tr>
                                </table>

                                <!-- End Footer -->
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>
    </div>
</body>
</html>
