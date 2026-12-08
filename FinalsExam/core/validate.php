<?php  
function validatePassword($pass_word) {
	if (strlen($pass_word) > 8) {
		# default at false and turns true if password has lowercase, uppercase, and number
		$hasLower = false; 
		$hasUpper = false; 
		$hasNumber = false; 

	    for ($i = 0; $i < strlen($pass_word); $i++) {
	    	if (ctype_lower($pass_word[$i])) {
	    		$hasLower = true; #turns true if password has lowercase letter
	        } 
	        elseif (ctype_upper($pass_word[$i])) {
	            $hasUpper = true; #turns true if password has uppercase letter
	        } 
	        elseif (ctype_digit($pass_word[$i])) {
	            $hasNumber = true; #turns true if password has number
	        }
	        if ($hasLower && $hasUpper && $hasNumber) {
	            return true; 
	        }
	    }
	}

	else {
		return false; 
	}
}

function sanitizeInput($data) { #ignores whitespace, slashes, and special characters to prevent XSS attacks
  $data = trim($data); #trim ignores spaces for inputs
  $data = stripslashes($data); #removes backslashes
  $data = htmlspecialchars($data); #converts special characters to HTML entities
  return $data;

}

?>