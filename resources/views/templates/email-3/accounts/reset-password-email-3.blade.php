<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password - Prime91</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;1,100;1,200;1,300;1,400;1,500;1,600&display=swap" rel="stylesheet">
    <style>
      body {
        background-color: #f3f4f4;
        font-family: Poppins, Helvetica, Verdana, Arial, sans-serif;
        font-size: .95rem;
        color: #485f7b;
      }
      .mail-wrapper {
        border-radius: 8px;
        background-color: #ffffff;
        border: 1px solid #5cbdfa;
        margin: 50px 80px;
        width: 600px;
      }
      .header {
        background: #5cbdfa;
        padding: 10px 0 5px 15px;
      }
      .content {
        text-align: center; 
        font-family: Poppins, Helvetica, Verdana, Arial, sans-serif;
        /* font-size: .95rem; */
        color: #485f7b;    
      }
      .message {
        padding: 0px 50px 20px;
        color: #506683;
      }
      /* CTA CSS START */
      a.cta-btn {
        background: #5cbdfa;
        padding: 10px 20px;
        color: #ffffff;
        border-radius: 5px;
        text-decoration : none;
      }
      a.cta-btn:hover {
        background: #2aa4f2;
      }
      /* CTA CSS END */

      /* SOC MED START */
      .socials {
       margin: 20px;
      }
      .socials a {
        background: #9eb1c9;
        color: #fff;
        padding: 7px 7px 3px 7px;
        margin: 5px;
        border-radius: 50%;
      }
      a.website:hover {
        background: #2963ae;
        color: #fff;
      }
      a.facebook:hover {
        background: #0c91f2;
        color: #fff;
      }
      a.twitter:hover {
        background: #2aa4f2;
        color: #fff;
      }
      a.linkedin:hover {
        background: #1d79ab;
        color: #fff;
      }
      
      /* SOCMED END */


      .content-footer {
        padding: 40px 30px 20px 30px;
      }
      .address {
        color:#6f8197;
        font-size:0.9rem;
      }
      .permission-notice {
        color:#9da7b3;
        font-size:.85rem;
        font-weight:300;
      }
      a{
        text-decoration: none;
        color: #2aa4f2;
        font-weight: bold;
      }

      /* RESPONSIVE START */
      @media only screen and (max-device-width: 600px), only screen and (max-width: 600px) {						
        .mail-wrapper, content, .responsive-img{
          width: 100% !important;
          margin: auto;
        }
      }
    </style>
  </head>

  <body>

    <div class="mail-wrapper" style="margin-left: auto;margin-right: auto;">
      <section class="content">
        {{-- <img src="{{ asset('/doi/deep.png') }}" alt="deepoffice_logo" title="Logo" height="22px" width="auto"> --}}
        <img src="{{ asset('doi/email-img/wave-2.png') }}" class="responsive-img">
        <div class="app-logo text-center">
            <img src="{{ asset('/doi/prime-logo.png')  }}" alt="prime91_by_deepoffice_logo" height="50px">
        </div>
        <div class="content-header" style="margin-bottom: 10px">
          <img src="{{ asset('doi/email-img/reset-password-img.png') }}" style="width: 320px;">
        </div>
        
        <div class="message">
            <h2>Password Reset</h2>
            <p style="text-align: left;">Hi <strong>First Name</strong>,</p>
            {{-- <p style="text-align: left;">Dear <strong>{{ $details['firstname'] }}</strong>,</p> --}}
            <p>A password reset for your account was requested. 
              Please click the button below to change your password.</p> <br>

            <p><a class="cta-btn" href="#" target="_blank">Change Password</a></p> <br>

            <p>Note that this link is valid for <b>24 hours</b>. After the time limit has expired, 
              you will have to resubmit the request for a password reset.</p>

            <p>If you did not authorize this change, please contact us immediately.</p>

            <p>Should you have questions or clarifications regarding your account, 
              kindly email the administrator at <b>info@deepofficepro.com</b>.</p>
  
            <p>Thank you.</p> <br>
  
            <p>Sincerely yours,<br/>
            <b>Prime91 Team</b></p>
          </div>

        <hr style="border:1px solid #dfdfdf">

        <section class="content-footer">
          <table>
            <tr>
              <td style="padding: 30px 0 0 !important; margin: auto">
                  <a href="#">
                      <img src="{{ asset('doi/prime-logo.png') }}" alt="Prime Logo" width="140" style="display: block; margin: 0 auto;">
                  </a>
              </td>
            </tr>

            <tr>
              <td style="padding: 30px !important;margin: auto; font-family: Arial, Helvetica, sans-serif; text-align: center; color:#6f8197; font-size:0.9rem;">
                  <p> 
                      <img src="{{ asset('/doi/email-img/icons/phone-call.png') }}" alt="telephone" height="15px"> 
                      +632 683 7565 <br>
                      <img src="{{ asset('/doi/email-img/icons/map.png') }}" alt="location" height="15px">  
                      7/F Unit B, 8 Rockwell, Hidalgo Dr, Rockwell Center, Makati City 1210
                  </p>
              </td>
            </tr>
            <tr>
              <td colspan="2">
                <div class="socials">
                  <a class="website" href="https://www.deepofficegroup.com" style="margin-left: auto; margin-right: auto;">
                    <img src="{{ asset('/doi/email-img/icons/globe.png') }}" alt="website" width="15px">
                  </a>
                  <a class="facebook" href="https://www.facebook.com/deepoffice">
                    <img src="{{ asset('/doi/email-img/icons/facebook.png') }}" alt="facebook" width="15px">
                  </a>
                  <a class="twitter" href="https://www.twitter.com/deepofficegroup">
                    <img src="{{ asset('/doi/email-img/icons/twitter.png') }}" alt="twitter" width="15px">
                  </a>
                  <a class="linkedin" href="https://www.linkedin.com/company/deepoffice">
                    <img src="{{ asset('/doi/email-img/icons/linkedin.png') }}" alt="linkedin" width="15px">
                  </a>
                </div>
              </td>
            </tr>
          </table>
          <br>
          <div class="permission-notice">
            <p>
              <i>You are receiving this email because you are subscribed to our Prime91 website or 
                  in our DeepOffice services. If you think you are receiving this by mistake, 
                  kindly disregard this message. For inquiries and comments, kindly contact us.
              </i>
            </p>
          </div>
        </section>
      </section>
    </div>
    
  </body>
</html>

