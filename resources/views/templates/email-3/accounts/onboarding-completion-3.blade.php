<!DOCTYPE html>
<html>
<head>
	<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Onboarding Completion - Prime91 </title>
	<style type m m="text/css">
		*{
			font-family: Arial, Helvetica, sans-serif;
		}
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
	
  <table cellpadding="0" cellspacing="0" width="100%" style="border-collapse: collapse; margin: auto; background-color: #f8fafc">
    <tr>
      <td style="padding: 0px !important; margin: auto">
        <table class="fluid" cellpadding="0" cellspacing="0" width="600" style="border-collapse: collapse; margin: 20px auto; border: 1px solid #5cbdfa; background-color: white; ">
            <tr>
                <td style="padding: 0px !important; margin: auto; background-color: white;">
                    <table class="fluid" cellpadding="0" cellspacing="0" width="600" style="border-collapse: collapse; margin: auto;">
                        {{-- Header --}}
                        <tr>
                            <td style="margin: auto">
                                <img class="fluidImg" src="{{ asset('doi/email-img/wave-2.png')}}" alt="DeepOffice Header" width="600" style="display: block; margin: 0 auto;">
                            </td>
                        </tr>
                        <tr>
                            <td style="padding: 20px 0px !important; margin: auto">
                                <img src="{{ asset('doi/email-img/completed-task-monochromatic.png') }}" alt="Invitation" width="250" style="display: block; margin: 0 auto;">
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>
          
          {{-- CONTENT --}}
          
            <tr>
                <td class="column">
                <table class="fluid"  cellpadding="0" cellspacing="0" width="600">
                    <!-- Email Title -->
                    <tr>
                        <td style="padding: 0 !important; font-family: Arial, Helvetica, sans-serif; font-size: 1.1rem; text-align: center; margin: auto; color: #506683;">
                        <h3>You're all set!</h3>
                        </td>
                    </tr>
                    <!--Email Text -->
                    <tr>
                        <td style="padding: 0 20px !important; font-family: Arial, Helvetica, sans-serif; text-align: center;color: #506683;">
                        <p>Hi <strong class="text-primary">Cyrus</strong>,</p>
                        {{-- <p style="text-align: left;">Dear <strong>{{ $details['firstname'] }}</strong>,</p> --}}
                            
                        <p>You're account details are complete. you can now use Prime91</p>
                        {{-- <div style="text-align: left; margin: 0px 0px 0px 100px;"> --}}
                            <p> <span class="text-primary">&#x2714;</span> Setup your Company Profile </p>
                            <p> <span class="text-primary">&#x2714;</span> Setup your Company Users </p>
                            <p> <span class="text-primary">&#x2714;</span> Accept Terms and Conditions </p>
                            <p> <span class="text-primary">&#x2714;</span> Accept Data Privary Consent and Agreement </p>
                        {{-- </div> --}}
                            <p style="margin: 50px 0px;">
                            <a class="cta-btn" href="" target="_blank">
                                Go Back to Prime91
                            </a>
                            </p>
            
                        <p>If you did not authorize this change, please contact us immediately.</p>
            
                        <p>If you have questions or clarifications regarding your account, 
                            kindly email the administrator at <b>info@deepofficeprime.com</b>.</p>
                
                        <p>Thank you.</p> <br>
                
                        <p>Sincerely yours,<br/>
                        <b class="text-primary">DeepOffice Team</b></p>
                        </td>
                    </tr>
                </table>
                </td>
            </tr>
            

          <tr>
            <td style="padding: 0px !important; margin: auto">
              <hr width="80%">
            </td>
          </tr>
          
          {{-- FOOTER --}}
          <tr>
            <td style="padding: 0 !important; margin: auto">
              <table class="fluid" cellpadding="0" cellspacing="0" width="600" style="border-collapse: collapse; margin: auto; background-color: white">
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
                  <td style="padding: 0px !important; margin: auto">
                    <table cellpadding="0" cellspacing="0" width="200px" style="border-collapse: collapse; margin: auto;background-color:">
                      
                      <tr>
                        <td style="padding: 0px !important; margin: auto;">
                          <a href="https://www.deepofficegroup.com" title="DeepOffice" target="_blank">
                            <img src="{{ asset('/doi/email-img/icons/globe.png') }}"  class="website" alt="DeepOffice Inc. Website" width="15" height="15" style="display: block; margin: 0 auto; /* background-color: #9eb1c9; */ color: #fff; border-radius: 50%; padding:10px">
                          </a>
                        </td>
                        <td style="padding: 0px !important; margin: auto;">
                          <a href="https://www.facebook.com/deepoffice" title="DeepOffice Facebook" target="_blank">
                            <img src="{{ asset('/doi/email-img/icons/facebook.png') }}"class="facebook" alt="DeepOffice Inc. Facebook" width="15" height="15" style="display: block; margin: 0 auto; /* background-color: #9eb1c9; */ color: #fff; border-radius: 50%; padding:10px">
                          </a>
                        </td>
                        <td style="padding: 0px !important; margin: auto;">
                          <a href="https://www.twitter.com/deepofficegroup" title="DeepOffice Twitter" target="_blank">
                            <img src="{{ asset('/doi/email-img/icons/twitter.png') }}" class="twitter" alt="DeepOffice Inc. Twitter" width="15" height="15" style="display: block; margin: 0 auto; /* background-color: #9eb1c9; */ color: #fff; border-radius: 50%; padding:10px">
                          </a>
                        </td>
                        <td style="padding: 0px !important; margin: auto;">
                          <a href="https://www.linkedin.com/company/deepoffice" title="DeepOffice LinkedIn" target="_blank">
                            <img src="{{ asset('/doi/email-img/icons/linkedin.png') }}" class="linkedin" alt="DeepOffice Inc. LinkedIn" width="15" height="15" style="display: block; margin: 0 auto; /* background-color: #9eb1c9; */ color: #fff; border-radius: 50%; padding:10px">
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
                        <td style="padding: 20px !important; margin: auto; color:#9da7b3; text-align: center; font-size:.85rem; font-weight:300;">
                          <p><i>You are receiving this email because you are subscribed 
                            to our Prime91 website or our DeepOffice services. 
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





