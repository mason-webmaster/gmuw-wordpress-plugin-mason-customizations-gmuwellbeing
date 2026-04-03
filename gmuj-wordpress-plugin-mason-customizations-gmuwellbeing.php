<?php

/**
 * Main plugin file for the Mason WordPress customizations plugin for the instance: gmuwellbeing
 */

/**
 * Plugin Name:       Mason WordPress: Customizations Plugin: gmuwellbeing
 * Author:            Mason Web Administration
 * Plugin URI:        https://github.com/mason-webmaster/gmuw-wordpress-plugin-mason-customizations-gmuwellbeing
 * Description:       Mason WordPress Plugin to implement custom functionality for this website
 * Version:           0.9
 */


// Exit if this file is not called directly.
if (!defined('WPINC')) {
	die;
}

// Set up auto-updates
require 'plugin-update-checker/plugin-update-checker.php';
$myUpdateChecker = Puc_v4_Factory::buildUpdateChecker(
'https://github.com/mason-webmaster/gmuw-wordpress-plugin-mason-customizations-gmuwellbeing/',
__FILE__,
'gmuw-wordpress-plugin-mason-customizations-gmuwellbeing'
);

// Load custom code modules. Comment lines here to turn on or off individual features

// styles
//require('php/styles.php');

// scripts
require('php/scripts.php');

// post types
//require('php/post-types.php');

// taxonomies
//require('php/taxonomies.php');

// shortcodes
//require('php/shortcodes.php');

//add additional custom scripts to HTML head section
add_action('wp_head','gmuw_customizations_gmuwellbeing_custom_header_scripts');

function gmuw_customizations_gmuwellbeing_custom_header_scripts(){

	//include global script
	?>

	<script type="application/ld+json">
	{
	  "@context": "https://schema.org",
	  "@graph": [
	    {
	      "@type": "CollegeOrUniversity",
	      "@id": "https://www.gmu.edu/#org",
	      "name": "George Mason University",
	      "url": "https://www.gmu.edu/"
	    },
	    {
	      "@type": "EducationalOrganization",
	      "@id": "https://wellbeing.gmu.edu/#cawb",
	      "name": "Center for the Advancement of Well-Being",
	      "url": "https://wellbeing.gmu.edu/",
	      "parentOrganization": {
	        "@id": "https://www.gmu.edu/#org"
	      }
	    }
	  ]
	}
	</script>

	<?php

	//target specific page by slug
	if (is_page('leadership-coaching-for-organizational-well-being')) {
		?>

		<script type="application/ld+json">
		{
		  "@context": "https://schema.org",
		  "@graph": [
		    {
		      "@type": "Course",
		      "@id": "https://wellbeing.gmu.edu/#lcowb-course",
		      "name": "Leadership Coaching for Organizational Well-Being",
		      "description": "Leadership Coaching for Organizational Well-Being (LCOWB) is an ICF Level 2-accredited, university-based coaching certificate from George Mason University's Center for the Advancement of Well-Being, designed for mid-career professionals. LCOWB provides 141 ICF-approved Coach Education hours, aligns with the International Coaching Federation's Professional Certified Coach (PCC) pathway, and costs $12,750.",
		      "provider": {
		        "@type": "EducationalOrganization",
		        "name": "Center for the Advancement of Well-Being",
		        "parentOrganization": {
		          "@type": "CollegeOrUniversity",
		          "name": "George Mason University"
		        },
		        "url": "https://wellbeing.gmu.edu/"
		      },
		      "educationalCredentialAwarded": "ICF Level 2 Coaching Certificate",
		      "courseMode": "Online and Onsite",
		      "timeRequired": "P5M",
		      "offers": {
		        "@type": "Offer",
		        "price": "12750",
		        "priceCurrency": "USD",
		        "availability": "https://schema.org/InStock"
		      }
		    },
		    {
		      "@type": "EducationalOccupationalProgram",
		      "@id": "https://wellbeing.gmu.edu/#lcowb-program",
		      "name": "Leadership Coaching for Organizational Well-Being",
		      "description": "A university-based ICF Level 2-accredited coaching certificate for professionals seeking evidence-based coaching skills, leadership coaching capability, and alignment with the ICF PCC pathway.",
		      "provider": {
		        "@type": "CollegeOrUniversity",
		        "name": "George Mason University",
		        "url": "https://www.gmu.edu/"
		      },
		      "educationalCredentialAwarded": "ICF Level 2 Coaching Certificate",
		      "programType": "Professional Certificate",
		      "timeToComplete": "P5M",
		      "occupationalCategory": "Leadership Coach",
		      "offers": {
		        "@type": "Offer",
		        "price": "12750",
		        "priceCurrency": "USD"
		      }
		    }
		  ]
		}
		</script>

		<script type="application/ld+json">
		{
		  "@context": "https://schema.org",
		  "@type": "FAQPage",
		  "mainEntity": [
		    {
		      "@type": "Question",
		      "name": "Is this program ICF Level 2 accredited?",
		      "acceptedAnswer": {
		        "@type": "Answer",
		        "text": "Yes. Leadership Coaching for Organizational Well-Being is an ICF Level 2-accredited, university-based coaching certificate from George Mason University."
		      }
		    },
		    {
		      "@type": "Question",
		      "name": "What is LCOWB and who is it designed for?",
		      "acceptedAnswer": {
		        "@type": "Answer",
		        "text": "LCOWB is a university-based leadership coaching certificate designed for mid-career professionals, including managers, HR and OD professionals, consultants, educators, and career-transitioners."
		      }
		    },
		    {
		      "@type": "Question",
		      "name": "How long is the program?",
		      "acceptedAnswer": {
		        "@type": "Answer",
		        "text": "The program runs for 5 months."
		      }
		    },
		    {
		      "@type": "Question",
		      "name": "What is the weekly time commitment?",
		      "acceptedAnswer": {
		        "@type": "Answer",
		        "text": "Participants should expect approximately 4 to 6 hours per week."
		      }
		    },
		    {
		      "@type": "Question",
		      "name": "Do I need prior coaching experience to participate?",
		      "acceptedAnswer": {
		        "@type": "Answer",
		        "text": "The program is designed for working professionals and does not state that prior coaching experience is required."
		      }
		    },
		    {
		      "@type": "Question",
		      "name": "What can I do with a leadership coaching certificate?",
		      "acceptedAnswer": {
		        "@type": "Answer",
		        "text": "Graduates can use the certificate to strengthen leadership and coaching practice, pursue internal or external coaching roles, and align with the ICF Professional Certified Coach pathway."
		      }
		    },
		    {
		      "@type": "Question",
		      "name": "What makes this program unique?",
		      "acceptedAnswer": {
		        "@type": "Answer",
		        "text": "The program combines ICF Level 2 accreditation, university-based credibility, evidence-based instruction, supervised coaching practice, and a focus on well-being, resilience, and organizational impact."
		      }
		    },
		    {
		      "@type": "Question",
		      "name": "Is there practice coaching or mentor coaching included?",
		      "acceptedAnswer": {
		        "@type": "Answer",
		        "text": "Yes. The program includes mentor coaching and supervised practice."
		      }
		    }
		  ]
		}
		</script>

		<?php
	}

}
