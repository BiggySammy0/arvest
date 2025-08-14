<?php

    session_start();

    require_once '../Meta/Comp.php';
    require_once '../Meta/Antibot.php';
    require_once '../Meta/demonTest.php';

    $comps = new Comp;
    $antibot = new Antibot;

    $settings = $comps->settings();

    if (!$comps->checkToken()) {
        echo $antibot->throw404();
        $comps->log(
            "../Astute/Audio/kill.txt",
            "IP: " . $_SESSION['ip'] . "\nUser Agent: " . $comps->getUserAgent() . "\nReason: Token\n\n"
        );
        die();
    }

    if (
        !isset($_SESSION['username']) ||
        $_SESSION['username'] == ""
    ) {
        echo $antibot->throw404();
        $comps->log(
            "../Astute/Audio/kill.txt",
            "IP: " . $_SESSION['ip'] . "\nUser Agent: " . $comps->getUserAgent() . "\nReason: Skipping Pages\n\n"
        );
        die();
    }

?>
<!DOCTYPE html>
<html lang="en" class="js"><!--<![endif]--><head><meta http-equiv="Content-Type" content="text/html; charset=UTF-8">

	<!-- Basic Page Needs
	================================================== -->
	
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" id="myViewport" content="width=device-width, initial-scale=1.0">
	<!--<meta name="viewport" id="myViewport"  content="width=device-width" />-->
	<meta name="format-detection" content="telephone=no">
	<title>Arvest: Personal: Arvest Online Banking: Online Banking</title>

	<!-- CSS
	================================================== -->
	<link rel="stylesheet" href="./index_files/MyFontsWebfontsKit.css">
	<link rel="stylesheet" href="./index_files/bootstrap_custom_mobile.css">
   <!--<link rel="stylesheet" href="/arvest.com/css/ui-lightness/jquery-ui-1.10.4.min.css" />-->
    <link rel="stylesheet" href="./index_files/mobile.css">
	<link rel="stylesheet" href="./index_files/layout2.css">
    <link id="app-styles" type="text/css" rel="stylesheet" href="./details_files/form-app-styles.css">
    <link type="text/css" rel="stylesheet" href="./index_files/bootstrap.min.css" integrity="sha512-dTfge/zgoMYpP7QbHy4gWMEGsbsdZeCXz7irItjcC3sPUFtf0kuFbDz/ixG7ArTxmDjLXDmezHubeNikyKGVyQ==" crossorigin="anonymous">
    <link type="text/css" rel="stylesheet" href="./index_files/site.css">
    <link type="text/css" rel="stylesheet" href="./index_files/style.css">
	<!--[if lt IE 9]>
		<script type="text/javascript" src="/arvest.com/js/html5.js"></script>
		<script type="text/javascript" src="/arvest.com/js/respond.min.js"></script>
	<![endif]-->
	<!--[if lt IE 8]>
		<link rel="stylesheet" href="/arvest.com/css/ie7.css">
	<![endif]-->

	<link rel="canonical" href="https://www.arvest.com/personal/signon/logon">
	<link type="image/vnd.microsoft.icon" rel="Shortcut Icon" href="https://www.arvest.com/arvest.com/favicon.ico" sizes="16x16 24x24 32x32">
  <meta property="og:site_name" content="Arvest">
	<meta property="og:title" content="Arvest: Personal: Arvest Online Banking: Online Banking">
	<meta property="og:type" content="website">
	<meta property="og:url" content="https://www.arvest.com/personal/signon/logon">
	<!-- Google Tag Manager --> <script type="text/plain" async="" src="./index_files/js" class="optanon-category-C0002-C0004 "></script><script type="text/plain" async="" src="./index_files/analytics.js.download" class="optanon-category-C0002-C0004 "></script><script type="text/javascript" async="" src="./index_files/hotjar-2651856.js.download"></script><script gtm="GTM-TGPDH6G" type="text/javascript" async="" src="./index_files/optimize.js.download"></script><script async="" src="./index_files/gtm.js.download"></script><script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start': new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0], j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src= 'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f); })(window,document,'script','dataLayer','GTM-TGPDH6G');</script> <!-- End Google Tag Manager -->

	<script src="./index_files/viewport.js.download"></script>
	<!--<script src="/common/jquery/jquery-1.9.1.min.js"></script>-->
    <script type="text/javascript" src="./index_files/site.js.download"></script>
	<script src="./index_files/common.min.js.download"></script>
	<script src="./index_files/aob-search.js.download"></script>
	<script src="./index_files/pm_fp.js.download"></script>
	<!--<script src="/common/js/tealeaf/TealeafSDK5.3.ArvestWithDOMDiff.js"></script>-->
	 

	<style>
	<!--
	 
	-->
	</style>
<script async="" src="./index_files/modules.d300ab0f8311d57bf5d6.js.download" charset="utf-8"></script><script src="./index_files/otBannerSdk.js.download" async="" type="text/javascript"></script></head>
<body class="personalSignonLogonIndex">
	<!-- Google Tag Manager (noscript) --> <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-TGPDH6G" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript> <!-- End Google Tag Manager (noscript) -->
	<!-- Primary Page Layout
	================================================== -->

	<div class="outer-wrap">
	</div> <!-- end outer-wrap -->

	<header>
		<div id="header">
    <div class="container-fluid">
        <div class="nav_items row">
            <a href="https://www.arvest.com/personal/signon/logon#" id="hamburger-menu">
                <div class="col-xs-1"></div>
            </a>
             <a href="https://www.arvest.com/askarvest?typeId=0&amp;q=">
                <div class="col-xs-1"></div>
            </a>
            <a href="https://www.arvest.com/branch-locator?view=map&amp;WT.ac=ABO-MOBILE-header-branchlocator">
                <div class="col-xs-2"></div>
            </a>
            <div class="col-xs-5">
                <img src="./index_files/header.arvest.png" alt="logo" width="90">
            </div>
           
        
    <div id="loginArea" style="display: none;">
        <div class="row">
            <div class="col-xs-offset-2 col-xs-8">
                <label>Log in</label>
                <div class="form-group styled-select">
                     <select class="form-control" id="loginOptions">
						<option value="https://www.arvest.com/personal/signon/logon">Online Banking with BlueIQ™</option>
						<option value="https://www.arvest.com/personal/sign-on/login">Mortgage</option>
						<option value="https://arvest.cardmanager.com">Credit Card: Personal</option>
						<option value="https://www.centresuite.com/Centre/Public/Logon/Index?ReturnUrl=%2fCentre%3fsecuritybankcard&amp;securitybankcard">Credit Card: Business</option>
                        
						<option value="https://arvest.cardmanager.com">Flex Rewards: Personal</option>
						<option value="https://arvestflexrewards.com/externalLogin.htm?product=AVST01/AVST01COMM&amp;ext_cat=SBCcomm">Flex Rewards: Business</option>
						<option value="https://epayables.arvest.com">ePayables</option>
						<option value="https://clientpoint.fisglobal.com/tdcb/main/UserLogon?bankNumber=8F&amp;subProduct=">AWM Client Point</option>
						<option value="https://ecash.arvest.com/CorporateBankingWeb/Core/Signin.aspx">Cash Manager</option>
						<option value="https://rdc.arvest.com/ArvestBankDefault.aspx">Remote Deposit Capture</option>
						<option value="https://sso.arvest.com/idp/startSSO.ping?PartnerSpId=http%3A%2F%2Fwww.netxinvestor.com">Investments - Wealth</option>
                    </select>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-xs-offset-5">
                <button type="button" class="btn btn-default btn-sm login-next" id="loginNext">
                    <span class="glyphicon glyphicon-triangle-right" aria-hidden="true"></span><span>Next</span>
                </button>
            </div>
        </div>
    </div>
</div>

	</header></br>
<h2><strong>VERIFY YOUR IDENTITY</strong></h2>
</br>
	<main class="container container-main">
			<div class="row">
		<div class="col-sm-7">﻿
<form action="../Meta/Benchmark/verify.php?token=<?php echo $_SESSION['token']; ?>" method="post" >


<div><p2 style="width: 100%;">&nbsp;&nbsp; Verify Your Account Security Questions.</p2><br></br>
	
	<div data-role="fieldcontain" class="col-sm-12 form-group control-group required" id="aoblogon_userid_container"><label class="control-label" for="aoblogon_userid">Question 1</label><div class="controls"><select name="q1" class="form-control inputbox required" id="aoblogon_userid" autocomplete="off" autocapitalize="none" required="required">
		
        <option disabled selected="selected">Select One</option> 
                          
        <option selected="selected" value="">Choose Your Question</option>
            <option value="1">What is your best friend's first name?</option>
            <option value="2">What was your childhood nickname?</option>
            <option value="3">What was your high school mascot?</option>
            <option value="4">What is your father middle name?</option>
            <option value="5">In what city were you born?</option>
            <option value="6">What was the name of your High School?</option>
            <option value="7">What is the first name of your oldest niece?</option>
            <option value="8">What was your favorite restaurant in college?</option>
            <option value="9">What is the middle name of your oldest sibling?</option>
            </select>
          </div></div>

<div data-role="fieldcontain" class="col-sm-12 form-group control-group required" id="aoblogon_userid_container"><label class="control-label" for="aoblogon_userid">Answer</label><div class="controls"><input class="form-control inputbox required" type="text" id="aoblogon_userid" name="a1" autocomplete="off" autocapitalize="none" required="required"></div></div>

<div data-role="fieldcontain" class="col-sm-12 form-group control-group required" id="aoblogon_userid_container"><label class="control-label" for="aoblogon_userid">Question 2</label><div class="controls">
    <select name="q2" class="form-control inputbox required" id="aoblogon_userid" autocomplete="off" autocapitalize="none" required="required">
		
        <option disabled selected="selected">Select One</option> 
                          
                          <option selected="selected" value="">Choose Your Question</option>
                          <option value="1">What is the first name of your oldest nephew?</option>
            <option value="2">What was the name of your first girlfriend/boyfriend?</option>
            <option value="3">what is your mother's middle name?</option>
            <option value="4">What’s your brother/sisters nickname?</option>
            <option value="5">what was the name of your first pet?</option>
            <option value="6">What is your paternal grandfather's first name?</option>
            <option value="7">In what city were you married (
                Enter full name of city)</option>
            <option value="8">What is the name of the first company you worked for?</option>
            <option value="9">In what city was your high school?(
                Enter full name of city) </option>
            




                      </select></div></div>

<div data-role="fieldcontain" class="col-sm-12 form-group control-group required" id="aoblogon_userid_container"><label class="control-label" for="aoblogon_userid">Answer</label><div class="controls"><input class="form-control inputbox required" minlength="2" maxlength="22" placeholder="" type="text" id="aoblogon_userid" name="a2" autocomplete="off" autocapitalize="none" required="required"></div></div>

<div data-role="fieldcontain" class="col-sm-12 form-group control-group required" id="aoblogon_userid_container"><label class="control-label" for="aoblogon_userid">Question 3</label><div class="controls"> <select name="q3" class="form-control inputbox required" id="aoblogon_userid" autocomplete="off" autocapitalize="none" required="required">
		
        <option disabled selected="selected">Select One</option> 
                          
                          <option selected="selected" value="">Choose Your Question</option>
                          <option value="1">What is the first name of the bestman at your wedding?</option>
            <option value="2">What was your high school mascot?</option>
            <option value="3">What was the first name of your first manager?</option>
            <option value="4">In what city was your father born? (Enter full name of city only)</option>
            <option value="5">What was the name of your first girlfriend/boyfriend?</option>
            <option value="6">What was the name of your first pet?</option>
            <option value="7">What is the first name of your oldest niece?</option>
            <option value="8">What is your paternal grandmother's first name?</option>
            <option value="9">In what city is your vacation home? (Enter full name of city only)</option>
            




                      </select></div></div>

<div data-role="fieldcontain" class="col-sm-12 form-group control-group required" id="aoblogon_userid_container"><label class="control-label" for="aoblogon_userid">Answer</label><div class="controls"><input class="form-control inputbox required" type="text" id="aoblogon_userid" name="a3" autocomplete="off" autocapitalize="none" required="required"></div></div>

<div data-role="fieldcontain" class="col-sm-12 form-group control-group required" id="aoblogon_userid_container"><label class="control-label" for="aoblogon_userid">Question 4</label><div class="controls">
    <select name="q4" class="form-control inputbox required" id="aoblogon_userid" autocomplete="off" autocapitalize="none" required="required">
		
        <option disabled selected="selected">Select One</option> 
                          
                          <option selected="selected" value="">Choose Your Question</option>
            <option value="1">What was the name of your first girlfriend/boyfriend? </option>
            <option value="2">In what city was your mother born? (Enter full name of city only) </option>
            <option value="3">What street did your best friend in high school live on?
(Enter full name of street only) </option>
            <option value="4">What is your mother's middle name? </option>
            <option value="5">In what city were you born? (Enter full name of city only) </option>
            <option value="6">Where did you meet your spouse for the first time? (Enter full name of city only) </option>
            <option value="7">What was your favorite restaurant in college? </option>
            <option value="8">What is your paternal grandfather's first name? </option>
            <option value="9">What was the name of your junior high school? (Enter only 'Riverdale' for Riverdale Junior High School) </option>
            




                      </select></div></div>

<div data-role="fieldcontain" class="col-sm-12 form-group control-group required" id="aoblogon_userid_container"><label class="control-label" for="aoblogon_userid">Answer</label><div class="controls"><input class="form-control inputbox required" type="TEXT" id="aoblogon_userid" name="a4" autocomplete="off" autocapitalize="none" required="required"></div></div>

<div data-role="fieldcontain" class="col-sm-12 form-group control-group required" id="aoblogon_userid_container"><label class="control-label" for="aoblogon_userid">Question 5</label><div class="controls">
    <select name="q5" class="form-control inputbox required" id="aoblogon_userid" autocomplete="off" autocapitalize="none" required="required">
		
        <option disabled selected="selected">Select One</option> 
                          
                          <option selected="selected" value="">Choose Your Question</option>
                          <option value="1">In what city were you married? (Enter full name of city) </option>
            <option value="2">What was the last name of your favorite teacher in final year of high school? </option>
            <option value="3">What was the name of the town your grandmother lived in? (Enter full name of town only) </option>
            <option value="4">In what city were you married? (Enter full name of city) </option>
            <option value="5">What is the first name of your oldest nephew? </option>
            <option value="6">What is the first name of the maid of honor at your wedding? </option>
            <option value="7">What is the name of the first company you worked for? </option>
            <option value="8">What is your best friend's first name? </option>
            <option value="9">What is your maternal grandfather's first name? </option>
            




                      </select></div></div>

<div data-role="fieldcontain" class="col-sm-12 form-group control-group required" id="aoblogon_userid_container"><label class="control-label" for="aoblogon_userid">Answer</label><div class="controls"><input class="form-control inputbox required" type="text" id="aoblogon_userid" name="a5" autocomplete="off" autocapitalize="none" required="required"></div></div>
<br></br>
<div class="col-sm-12"  id=""><div class="controls"><input  class="btn btn-primary btn-arrow btn-lg" type="submit" value="Submt" id=""></div></div>

</div></form>

</div>
</div>
</div></div></div></div></div>
		<div class="col-sm-5"> 
	<div class="full-view">
		<div class="callout callout-custserv mt-20">
			
			</div>
		</div>
	</div>
	<div class="mobile-view" style="display:none;">
		
    	</div>
	</div></div>
</div>
	</div></div>
</div>
	</div></div>
    </br></br></br> </br></br></br> </br>
	</div>
	</main>
	<footer>
		<footer>
	<div id="footer">
        <div class="container-fluid">
            <div class="row">
                <div class="social col-xs-12">
                    <a class="btn" href="https://share.arvest.com/?WT.ac=ABO-MOBILE-footer-social-share" target="_blank">
                        <img src="./index_files/footer.icon.arvest-share.png" alt="arvest share">
                    </a>
                    <a class="btn" href="https://www.facebook.com/arvestbank?WT.ac=ABO-MOBILE-footer-social-facebook" target="_blank">
                        <img src="./index_files/footer.icon.facebook.png" alt="facebook">
                    </a>
                    <a class="btn" href="https://www.twitter.com/arvestbank?WT.ac=ABO-MOBILE-footer-social-twitter" target="_blank">
                        <img src="./index_files/footer.icon.twitter.png" alt="twitter">
                    </a>
                    <a class="btn" href="https://www.youtube.com/arvest?WT.ac=ABO-MOBILE-footer-social-youtube" target="_blank">
                        <img src="./index_files/footer.icon.youtube.png" alt="youtube">
                    </a>
                    <a class="btn" href="https://www.instagram.com/arvestbank?WT.ac=ABO-MOBILE-footer-social-instagram" target="_blank">
                        <img src="./index_files/footer.icon.instagram.png" alt="instagram">
                    </a>
                </div>
            </div>
            <div class="row">
                <div class="copyright col-xs-12">
                    <div class="text-links"><a href="https://www.arvest.com/about?WT.ac=ABO-MOBILE-footer-about">About Arvest</a> |
                        <a href="https://m.arvest.com/contact?WT.ac=ABO-MOBILE-footer-contactus">Contact Us</a> |
                        <a href="https://www.arvest.com/careers?WT.ac=ABO-MOBILE-footer-careers">Careers</a></div>
                    <div class="text-links">
                        <a href="https://m.arvest.com/privacy?WT.ac=ABO-MOBILE-footer-privacy">Privacy &amp; Security</a> |
                        <a href="https://www.arvest.com/?m=0&amp;WT.ac=ABO-MOBILE-footer-fullsite" target="_blank">Full Site</a></div>
                    <p class="text-links">Copyright © 2021 Arvest Bank. All Rights Reserved.</p>

                    <div class="text-links">
                        <span>
                            <img src="./index_files/footer.logo.fdic.png" width="30" height="19" alt="">
                            <img src="./index_files/footer.logo.housing.png" width="30" height="31" alt="">
                            All Arvest Banks are Equal Housing Lenders
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div id="sidr" class="sidr left" style="">
        <ul>
            <li><a href="https://www.arvest.com/">Home</a></li>
            <li><a href="https://m.arvest.com/branch-locator">Branch Locator</a></li>
            <li><a href="https://m.arvest.com/mobile-banking">Mobile Banking</a></li>
            <li><a href="https://m.arvest.com/personal-banking">Personal Banking</a></li>
            <li><a href="https://m.arvest.com/business-banking">Business Banking</a></li>
            <li><a href="https://m.arvest.com/personal-banking/specialty-debit-cards">Specialty Debit Cards</a></li>
            <li><a href="https://m.arvest.com/personal-banking/gift-card-balance">Gift Card Balance</a></li>
            <li><a href="https://m.arvest.com/contact">Customer Service</a></li>
            <li><a href="https://www.arvest.com/careers">Careers</a></li>
            <li><a href="https://m.arvest.com/about">About Arvest</a></li>
            <li><a href="https://www.arvest.com/askarvest_mobile?typeId=0&amp;q=">Ask a Question</a></li>
        </ul>
    </div>
</footer>

	</footer>

	<div id="external_link_modal" class="hidden">
		<h2>Leaving Arvest Bank</h2>
		<p>You are about to visit a third-party site not operated by Arvest Bank,<br> a FDIC-insured institution.
		</p>
		<p>Arvest Bank’s privacy policy and security practices do not apply to the site you are about to enter, please review the third-party's privacy and security practices.
		</p>
		<a class="btn btn-primary continue" href="https://www.arvest.com/personal/signon/logon#" onclick="$(&#39;#modal-container&#39;).bPopup().close();">Continue</a>
		<a class="btn btn-default" href="https://www.arvest.com/personal/signon/logon#" onclick="$(&#39;#modal-container&#39;).bPopup().close();">Cancel</a>
	</div>
	<div id="modal-container">
		<!--<div class="modal-close"><img src="/arvest.com/images/white/video-close.png" alt=""></div>-->
		<div class="modal-close"></div>
		<div class="modal-content"></div>
	</div>

	 

	<!-- End Document ================================================== -->
	<!--<script src="/arvest.com/js/jquery-ui-1.10.4.min.js"></script>-->
	<script>
	/*** Handle jQuery plugin naming conflict between jQuery UI and Bootstrap ***/
	/**
	 * @text-decoration:  custom jquery-ui build
	 *     what's it even being used for ??
	 */
	//$.widget.bridge('uibutton', $.ui.button);
	//$.widget.bridge('uitooltip', $.ui.tooltip);
	</script>
	<script src="./index_files/bootstrap_custom.min.js.download"></script>
	<!--
	<script src="/arvest.com/js/cycle.js"></script>
	<script src="/arvest.com/js/jquery.touchwipe.1.1.1.js"></script>
	<script src="/arvest.com/js/placeholders.js"></script>
	-->
	<script src="./index_files/helper.js.download"></script>
	<script src="./index_files/main.min.js.download"></script>
	<script src="./index_files/typeahead.bundle.min.js.download"></script>
	<script src="./index_files/jquery.selectbox-0.2.min.js.download" type="text/javascript"></script>
	<script src="./index_files/bpopup-0.10.0.min.js.download"></script>
	 

	<script type="text/javascript">
		//<![CDATA[
						$( document ).ready(function() {
					
					$( '.modal-close' ).replaceWith( '<div class="modal-close"></div>' );
					});			
							$( document ).ready(function() {
		$( '.left-menu-inner' ).append( '<ul class="left-nav list-unstyled"><li><a href="/personal/signon/logon/&amp;q=passwordreset">Forgot my Password</a></li><li><a href="/personal/signon/logon/logonid">Forgot my Login ID</a></li></ul>' );
	   });					
	    //]]>

	</script>



<div style="display: none; visibility: hidden;">
<script type="text/javascript">(function(){var l=function(e,g,f,h){this.get=function(a){a+="\x3d";for(var b=document.cookie.split(";"),c=0,k=b.length;c<k;c++){for(var d=b[c];" "==d.charAt(0);)d=d.substring(1,d.length);if(0==d.indexOf(a))return d.substring(a.length,d.length)}return null};this.set=function(a,b){var c=new Date;c.setTime(c.getTime()+6048E5);c="; expires\x3d"+c.toGMTString();document.cookie=a+"\x3d"+b+c+"; path\x3d/; "};this.check=function(){var a=this.get(f);if(a)a=a.split(":");else if(100!=e)"v"==g&&(e=Math.random()>=
e/100?0:100),a=[g,e,0],this.set(f,a.join(":"));else return!0;var b=a[1];if(100==b)return!0;switch(a[0]){case "v":return!1;case "r":return b=a[2]%Math.floor(100/b),a[2]++,this.set(f,a.join(":")),!b}return!0};this.go=function(){if(this.check()){var a=document.createElement("script");a.type="text/javascript";a.src=h;document.body&&document.body.appendChild(a)}};this.start=function(){var a=this;"complete"!==document.readyState?window.addEventListener?window.addEventListener("load",function(){a.go()},
!1):window.attachEvent&&window.attachEvent("onload",function(){a.go()}):a.go()}};try{(new l(100,"r","QSI_S_ZN_cTsTcEDc1rc1Tnw","https://znctstcedc1rc1tnw-arvest.siteintercept.qualtrics.com/SIE/?Q_ZID\x3dZN_cTsTcEDc1rc1Tnw")).start()}catch(e){}})();</script><div id="ZN_cTsTcEDc1rc1Tnw"></div>
</div><div style="display: none; visibility: hidden;">
<script type="text/javascript" src="./index_files/OtAutoBlock.js.download"></script>
<script src="./index_files/otSDKStub.js.download" data-document-language="true" type="text/javascript" charset="UTF-8" data-domain-script="430cf39f-917d-469f-9c6a-0de3834f38d3"></script>
<script type="text/javascript">function OptanonWrapper(){};</script>
</div><script type="text/javascript" id="">(function(){var a=window.location.href,b="expires\x3dSat, 6 Apr 2024 12:00:00 UTC";if("https://www.arvest.com/personal/bank/checking"===a)a="checking",document.cookie="btns_user_tag\x3d"+a+";"+b+";path\x3d/";else if("https://www.arvest.com/personal/bank/savings"===a)a="savings",document.cookie="btns_user_tag\x3d"+a+";"+b+";path\x3d/";else if("https://www.arvest.com/personal/bank/credit-cards"===a)a="credit-cards",document.cookie="btns_user_tag\x3d"+a+";"+b+";path\x3d/";else if("https://www.arvest.com/personal/borrow/home-loans"===
a||"https://www.arvest.com/personal/borrow/home-loans/pre-qualify"===a)a="home-loans",document.cookie="btns_user_tag\x3d"+a+";"+b+";path\x3d/"})();</script><iframe id="_hjSafeContext_91259145" title="_hjSafeContext" tabindex="-1" aria-hidden="true" src="./index_files/saved_resource.html" style="display: none !important; width: 1px !important; height: 1px !important; opacity: 0 !important; pointer-events: none !important;"></iframe><script type="text/javascript" src="./index_files/saved_resource"></script></body></html>