<!DOCTYPE html>
<html>
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Verify Email - Prime91 </title>
	<style type m m="text/css">
		*{
			font-family: Arial, Helvetica, sans-serif;
		}
    /* CTA BUTTON */
		a.cta-btn {
      background-color: #5cbdfa;
      padding: 10px 15px;
      color: #ffffff;
      border-radius: 5px;
      text-decoration : none;
      }
    a.cta-btn:hover {
      background-color: #2aa4f2;
    }
    /* SOCMED BUTTONS */
    .website {
      background-color: #9eb1c9 ;
    }
    .facebook {
      background-color: #9eb1c9;
    }
    .twitter {
      background-color: #9eb1c9;
    }
    .linkedin{
      background-color: #9eb1c9;
    }
    .website:hover {
      background-color: #2963ae;
    }
    .facebook:hover {
      background-color: #0c91f2;
    }
    .twitter:hover {
      background-color: #2aa4f2;
    }
    .linkedin:hover {
      background-color: #1d79ab;
    }
    
		@media only screen and (max-device-width: 600px),
      only screen and (max-width: 600px) {						
          .fluid{
            width: 100% !important;
            margin: auto;
          }
          .fluidImg {
          width: 100% !important;
          height: auto !important;
          display: block !important;
			    }
				
          .fluidImg2{
            width: 80% !important;
                height: auto !important;
                display: block !important;
          }
          .block{
            display: block !important;
            margin-bottom: 20px;
          }
	    }
	</style>
</head>

<body style="padding: 0; margin: 0;">
	<table cellpadding="0" cellspacing="0"width="100%" style="border-collapse: collapse; margin: auto; background-color: #f8fafc;">
		<tr>
			<td style="padding: 0px !important; margin: auto">
				<table class="fluid" cellpadding="0" cellspacing="0" width="600" style="border-collapse: collapse; margin: 20px auto; border: 1px solid #5cbdfa; background-color: white; ">
					<tr>
						<td style="padding: 0px !important; margin: auto; background-color: white;">
							<table class="fluid" cellpadding="0" cellspacing="0" width="600" style="border-collapse: collapse; margin: auto;">
                                {{-- Header --}}
                                <tr>
                                    <td style="margin: auto">
                                        <a href="#">
                                            <img class="fluidImg" src="{{ asset('doi/email-img/wave-2.png')}}" alt="DeepOffice Header" width="600" style="display: block; margin: 0 auto;">
                                        </a>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="padding: 20px 0px !important; margin: auto">
                                        <a href="#">
                                            {{-- <img src="{{ asset('doi/prime-logo.png') }}" alt="Prime91 Logo" width="150" style="display: block; margin: 0 auto;"> --}}
                                        </a>
                                    </td>
                                </tr>
						    </table>
						</td>
					</tr>
					
                    {{-- CONTENT --}}
					<tr>
						<td style="padding: 0px !important; margin: auto">
							<table class="fluid" cellpadding="0" cellspacing="0" width="600" style="border-collapse: collapse; margin: auto;">
                                <tr>
                                    <td style="padding: 0px !important; margin: auto;">
                                        <a href="#" target="_blank">
                                            <img class="fluidImg2" src="{{ asset('doi/email-img/verify-img.png') }}" alt="Confirm Email Image" width="400" style="display: block; margin: 0 auto;">
                                        </a>
									</td>
								</tr>
                                <tr>
                                    <td style="padding: 0 !important; font-family: Arial, Helvetica, sans-serif; text-align: center; margin: auto; color: #506683;">
                                        <h2>Email Confirmation</h2>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="padding: 0 30px 30px!important; font-family: Arial, Helvetica, sans-serif; font-size: 14px; line-height: 140%; text-align: center; background-color:white; color: #506683; margin: auto;">
                                        {{-- <p><strong>Hello {{ $details->first_name }}!</strong>,</p> --}}
                                        <p><strong>Hello First Name</strong></p>
                                        <p>Please click the button below to verify your email address.</p>
                                        
                                        {{-- <p><a class="cta-btn" href="{{ $details->role == 'Client' ? route('invitations.complete', $details->token): route('invitations.accept', $details->token) }}" target="_blank">Verify Email and Activate Account</a></p><br /> --}}
                                        <p style="margin: 30px;"><a class="cta-btn" href="" target="_blank">Verify Email Address</a></p>
                                        {{-- <p><a class="cta-btn" href="{{ route('invitations.accept', $details->token) }}" target="_blank">Verify Email and Activate Account</a></p><br /> --}}
                                        
                                        <p>If you did not create an account, no further action is required.</p>
                                        <p>If you have questions or clarifications regarding this account, 
                                        kindly email the administrator at <strong>info@deepofficepro.com</strong>.</p>

                                        <p>Thank you.</p>

                                        <p>Sincerely yours,<br />
                                        <b>DeepOffice Team</b></p>

                                    </td>
                                </tr>
							</table>
						</td>
					</tr>

                    <tr>
                        <td style="padding: 0px !important; margin: auto;">
                        <hr width="80%">
                        </td>
                    </tr>
					
                    {{-- FOOTER --}}
					<tr>
						<td style="padding: 0 !important; margin: auto;">
							<table class="fluid" cellpadding="0" cellspacing="0" width="600" style="border-collapse: collapse; margin: auto; background-color: white;">
                                <tr>
                                    <td style="padding: 30px 0 0 !important; margin: auto;">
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
                                    <td style="padding: 0px !important; margin: auto">
                                        <table cellpadding="0" cellspacing="0" width="200px" style="border-collapse: collapse; margin: auto;">
                                            <tr>
                                                <td style="padding: 0px !important; margin: auto;">
                                                    <a href="https://www.deepofficegroup.com" title="DeepOffice" target="_blank">
                                                        <img src="{{ asset('/doi/email-img/icons/globe.png') }}" class="website" alt="DeepOffice Inc. Website" width="15" height="15" style="display: block; margin: 0 auto; /* background-color: #9eb1c9; */ color: #fff; border-radius: 50%; padding:10px">
                                                    </a>
                                                </td>
                                                <td style="padding: 0px !important; margin: auto;">
                                                    <a href="https://www.facebook.com/deepoffice" title="DeepOffice Facebook" target="_blank">
                                                        <img src="{{ asset('/doi/email-img/icons/facebook.png') }}" class="facebook" alt="DeepOffice Inc. Facebook" width="15" height="15" style="display: block; margin: 0 auto; /* background-color: #9eb1c9; */ color: #fff; border-radius: 50%; padding:10px">
                                                    </a>
                                                </td>
                                                <td style="padding: 0px !important; margin: auto;">
                                                    <a href="https://www.twitter.com/deepofficegroup" title="DeepOffice Twitter" target="_blank">
                                                        <img src="{{ asset('/doi/email-img/icons/twitter.png') }}" class="twitter" alt="DeepOffice Inc. Twitter" width="15" height="15" style="display: block; margin: 0 auto; /* background-color: #9eb1c9; */ color: #fff; border-radius: 50%; padding:10px">
                                                    </a>
                                                </td>
                                                <td style="padding: 0px !important; margin: auto;">
                                                    <a href="https://www.linkedin.com/company/deepoffice" title="DeepOffice LinkedIn" target="_blank">
                                                        <img src="{{ asset('/doi/email-img/icons/linkedin.png') }}" class="linkedin" alt="DeepOffice Inc. LinkedIn" width="15" height="15"style="display: block; margin: 0 auto; /* background-color: #9eb1c9; */  color: #fff; border-radius: 50%; padding:10px">
                                                    </a>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>

                                <tr>
                                    <td style="padding: 0px !important; margin: auto;">
                                        <table cellpadding="0" cellspacing="0" width="100%" style="border-collapse: collapse; margin: auto; ">
                                            <tr>
                                                <td style="padding: 20px !important; margin: auto; color:#9da7b3; text-align: center; font-size:.85rem;  font-weight:300;">
                                                    <p><i>You are receiving this email because you are subscribed 
                                                        to our Prime91 website or in our DeepOffice services. 
                                                        If you think you are receiving this by mistake, kindly disregard this message. 
                                                        For inquiries and comments, kindly contact us.</i></p>
                                                
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>

                                <tr>
                                    <td style="margin: auto">
                                        <a href="#">
                                            <img class="fluidImg" src="{{ asset('doi/email-img/wave-3.png')}}" alt="DeepOffice Header" width="600" style="display: block; margin: 0 auto;">
                                        </a>
                                    </td>
                                </tr>
						    </table>
						</td>
					</tr>
					
				</table>
            </td>
        </tr>	
    </table>		
</body>
</html>