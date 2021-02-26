<?php defined('DIRECT') OR exit('No direct script access allowed');

/**
 * 
 */
if( ! function_exists('decryptVals') ){

	function decryptVals($el, $vals = null){

		if(!isset($vals)){
			$vals = array(
				'name',
				'deal_name', 
				'client_name', 
				'clients_company_name',
				'clients_company',
				'company_name', 
				'kontragent_name',
				'path',
				'summa', 'komissia',
				'document',
				'inn', 'kpp', 'ogrn', 'payment_account',
				'doc_name', 'doc2_name', 'doc_path', 'doc2_path',
				'company_address', 'bank', 'swift_code', 'bank_address', 'nomer_cheta'
			);
		}
		foreach ($vals as $value) {
			if(is_array($el)){
				array_walk($el, function(&$item)use($value){
					if(isset($item->$value))
						$item->$value = Decrypt($item->$value);
				});
			}elseif(is_object($el)){
				if(isset($el->$value))
					$el->$value = Decrypt($el->$value);
			}
		}
		return $el;
	}
}

/**
 * 
 */
if( ! function_exists('Encrypt') ){
	function Encrypt($string)
	{
		$ivlen = openssl_cipher_iv_length($cipher="AES-128-CBC");
		$iv = openssl_random_pseudo_bytes($ivlen);
		$ciphertext_raw = openssl_encrypt($string, $cipher, ENCRYPTION_KEY, $options=OPENSSL_RAW_DATA, $iv);
		$hmac = hash_hmac('sha256', $ciphertext_raw, ENCRYPTION_KEY, $as_binary=true);
		$ciphertext = base64_encode( $iv.$hmac.$ciphertext_raw );
		return $ciphertext;
	}
}

/**
 * 
 */
if( ! function_exists('Decrypt') ){
	function Decrypt($string)
	{
		if(strpos($string, '^') !== false){
			$string = explode('^', $string);
			// debug($string);
			$res = array();
			foreach($string as $str){
				// var_dump($str);
				$res[] = DecryptStr($str);
			}
			// debug($res);
			return implode('^', $res); 
		}else{
			return DecryptStr($string);
		}
	}
}

function DecryptStr($string){
	$c = base64_decode($string);
	$ivlen = openssl_cipher_iv_length($cipher="AES-128-CBC");
	$iv = substr($c, 0, $ivlen);
	$hmac = substr($c, $ivlen, $sha2len=32);
	$ciphertext_raw = substr($c, $ivlen+$sha2len);
	$plaintext = openssl_decrypt($ciphertext_raw, $cipher, ENCRYPTION_KEY, $options=OPENSSL_RAW_DATA, $iv);
	// debug($plaintext);
	$calcmac = hash_hmac('sha256', $ciphertext_raw, ENCRYPTION_KEY, $as_binary=true);
	if ($hmac == $calcmac) return $plaintext;
}