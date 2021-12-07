<?php
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

function date_formatting($date)
{
	$year = substr($date, 0, 4);
	$month = substr($date, 4, 2);
	$day = substr($date, 6, 2);
	if (strlen($month) == 1) {
		$month = '0' . $month;
	}
	if (strlen($day) == 1) {
		$day = '0' . $day;
	}
	$result = $year . '-' . $month . '-' . $day;
	return $result;
}

function split_name($name)
{
	$parts = array();

	while (strlen(trim($name)) > 0) {
		$name = trim($name);
		$string = preg_replace('#.*\s([\w-]*)$#', '$1', $name);
		$parts[] = $string;
		$name = trim(preg_replace('#' . $string . '#', '', $name));
	}

	if (empty($parts)) {
		return false;
	}

	$parts = array_reverse($parts);
	$name = array();
	$name['first_name'] = $parts[0];
	$name['middle_name'] = (isset($parts[2])) ? $parts[1] : '';
	$name['last_name'] = (isset($parts[2])) ? $parts[2] : (isset($parts[1]) ? $parts[1] : '');

	return $name;
}

function excel2phpdate($excel_date, $format = false)
{
	$php_date = ($excel_date - 25569) * 86400;
	if ($format) {
		$php_date = date('Y-m-d', $php_date);
	}
	return $php_date;
}

function constantValue($name, $date = null)
{
	$result = null;
	$foundValues = App\Constant::where('name', $name)->get();
	if ($foundValues->isEmpty()) {
		$result = null;
	} else {
		if ($date) {
			$foundValues = $foundValues->sortBy('created_at');
			$prevValue = null;
			foreach ($foundValues as $foundValue) {
				if ($prevValue) {
					if (($date >= $prevValue->created_at) && ($date < $foundValue->created_at)) {
						$result = $prevValue->value;
					}
					$prevValue = $foundValue;
				} else {
					if ($date < $foundValue->created_at) {
						$result = $foundValue->value;
					}
					$prevValue = $foundValue;
				}
			}
			if (!$result) {
				if ($prevValue == $foundValue) {
					$result = $foundValue->value;
				}
			}
		} else {
			$value = $foundValues->sortByDesc('created_at')->first();
			if ($value) {
				$result = $value->value;
			}
		}
	}
	return $result;
}

function agreementToken($length = 10)
{
	$characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
	$charactersLength = strlen($characters);
	$numbers = '0123456789';
	$numbersLength = strlen($numbers);
	$token = '';
	$selector = 0;
	do {
		for ($i = 0; $i < $length; $i++) {
			if ($selector == 0) {
				$token .= $characters[rand(0, $charactersLength - 1)];
			} else {
				$token .= $numbers[rand(0, $numbersLength - 1)];
			}
			$selector = rand(0, 1);
		}
		$token_found = App\Agreement::where('token', $token)->first();
	} while ($token_found);
	return strtoupper($token);
}

function endsWith($haystack, $needle)
{
	$length = strlen($needle);
	if ($length == 0) {
		return true;
	}

	return (substr($haystack, -$length) === $needle);
}

function revertDate($string_date, $model = 'Y-m-d')
{
	$result = $string_date;
	$day = substr($string_date, 0, 2);
	$month = substr($string_date, 3, 2);
	$year = substr($string_date, 6);
	$base_date_format = $year . '-' . $month . '-' . $day;
	$base_date_format = strtotime($base_date_format);
	switch ($model) {
		case 'Y-m-d':
			$new_date_format = $year . '-' . $month . '-' . $day;
			$result = date($new_date_format, $base_date_format);
			break;
	}
	return $result;
}

function money($val, $return = '$0', $curr = 'COP', $round = 0)
{
	if ($val == null) {
		return $return;
	}
	if (is_int($val) || is_numeric($val)) {
		$result = round($val, $round);
		$result = '$' . formatcurrency($result, $curr);
	} elseif (is_string($val)) {
		if (endsWith($val, ',00')) {
			$val = substr($val, 0, strlen($val) - 3);
		}
		if (endsWith($val, '.00')) {
			$val = substr($val, 0, strlen($val) - 3);
		}
		$result = str_replace(',', '', str_replace('$', '', str_replace('.', '', $val)));
		$result = (int)$result;
	}
	return $result;
}

function relation_fields($fields_string)
{
	$result = null;
	$result = explode(' ', $fields_string);
	return $result;
}

function relation_fields_replace($origin_string, $fields_array, $options = [])
{
	foreach ($fields_array as $field => $value) {
		if (isset($options[$field])) {
			$value = call_user_func($options[$field], $value);
		}
		$origin_string = str_replace($field, $value, $origin_string);
	}
	return $origin_string;
}

function clearText($string, $length = null)
{
	$unwanted_array = [
		'Š' => 'S', 'š' => 's', 'Ž' => 'Z', 'ž' => 'z', 'À' => 'A', 'Á' => 'A', 'Â' => 'A', 'Ã' => 'A', 'Ä' => 'A', 'Å' => 'A', 'Æ' => 'A', 'Ç' => 'C', 'È' => 'E', 'É' => 'E',
		'Ê' => 'E', 'Ë' => 'E', 'Ì' => 'I', 'Í' => 'I', 'Î' => 'I', 'Ï' => 'I', 'Ñ' => 'N', 'Ò' => 'O', 'Ó' => 'O', 'Ô' => 'O', 'Õ' => 'O', 'Ö' => 'O', 'Ø' => 'O', 'Ù' => 'U',
		'Ú' => 'U', 'Û' => 'U', 'Ü' => 'U', 'Ý' => 'Y', 'Þ' => 'B', 'ß' => 'Ss', 'à' => 'a', 'á' => 'a', 'â' => 'a', 'ã' => 'a', 'ä' => 'a', 'å' => 'a', 'æ' => 'a', 'ç' => 'c',
		'è' => 'e', 'é' => 'e', 'ê' => 'e', 'ë' => 'e', 'ì' => 'i', 'í' => 'i', 'î' => 'i', 'ï' => 'i', 'ð' => 'o', 'ñ' => 'n', 'ò' => 'o', 'ó' => 'o', 'ô' => 'o', 'õ' => 'o',
		'ö' => 'o', 'ø' => 'o', 'ù' => 'u', 'ú' => 'u', 'û' => 'u', 'ý' => 'y', 'þ' => 'b', 'ÿ' => 'y'
	];
	$string = strtr($string, $unwanted_array);
	$string = strtolower($string);
	$string = str_replace(' ', '', $string);
	if ($length <> null) {
		if (strlen($string) > $length) {
			$string = substr($string, 0, $length);
		}
	}
	$string = preg_replace("/[^a-zA-Z]/", "", $string);
	return $string;
}

function DatesMonth($month, $year)
{
	$num = cal_days_in_month(CAL_GREGORIAN, $month, $year);
	$dates_month = array();

	for ($i = 1; $i <= $num; $i++) {
		$mktime = mktime(0, 0, 0, $month, $i, $year);
		$date = date("Y-m-d", $mktime);
		$dates_month[$date] = $date;
	}

	return $dates_month;
}

function DateRange($start, $end, $mode = false)
{
	$result = [];
	if (!(is_int($start))) {
		$start = strtotime(substr($start, 0, 10));
	}
	if (!(is_int($end))) {
		$end = strtotime(substr($end, 0, 10));
	}
	if ($mode) {
		$wk = 5;
	} else {
		$wk = 7;
	}
	while ($start <= $end) {
		if (date('N', $start) <= $wk) {
			$current = date('Y-m-d', $start);
			$result[$current] = $current;
		}
		$start += 86400;
	}
	return $result;
}

function string2array($object)
{
	if (is_array($object)) {
		$result = '';
		$first_key = key($object);
		foreach ($object as $key => $value) {
			if ($key == $first_key) {
				$result = $result . $key . '=' . $value;
			} else {
				$result = $result . '&' . $key . '=' . $value;
			}
		}
	} elseif (is_string($object)) {
		$result = [];
		$params = explode('&', $object);
		foreach ($params as $key => $string) {
			$parameter = explode('=', $string);
			if (count($parameter) == 2) {
				$result[$parameter[0]] = $parameter[1];
			}
		}
	}
	return $result;
}

function ReplaceArray(&$model, $replacement_array)
{
	foreach ($replacement_array as $property => $evaluation) {
		if ($evaluation == null) {
			unset($model[$property]);
		} else {
			$evaluation = str_replace('MODEL', '$model', $evaluation);
			$evaluation = str_replace('KEY', '$model->' . $property, $evaluation);
			$evaluation = '$model->' . $property . ' = ' . $evaluation;
			try {
				eval($evaluation);
			} catch (\Exception $e) {
				dd($evaluation, $e);
			}
		}
	}
}

function formatcurrency($floatcurr, $curr = "USD")
{
	if ($curr == null) {
		$curr = 'COP';
	}
	$currencies['ARS'] = array(2, ',', '.');          //  Argentine Peso
	$currencies['AMD'] = array(2, '.', ',');          //  Armenian Dram
	$currencies['AWG'] = array(2, '.', ',');          //  Aruban Guilder
	$currencies['AUD'] = array(2, '.', ' ');          //  Australian Dollar
	$currencies['BSD'] = array(2, '.', ',');          //  Bahamian Dollar
	$currencies['BHD'] = array(3, '.', ',');          //  Bahraini Dinar
	$currencies['BDT'] = array(2, '.', ',');          //  Bangladesh, Taka
	$currencies['BZD'] = array(2, '.', ',');          //  Belize Dollar
	$currencies['BMD'] = array(2, '.', ',');          //  Bermudian Dollar
	$currencies['BOB'] = array(2, '.', ',');          //  Bolivia, Boliviano
	$currencies['BAM'] = array(2, '.', ',');          //  Bosnia and Herzegovina, Convertible Marks
	$currencies['BWP'] = array(2, '.', ',');          //  Botswana, Pula
	$currencies['BRL'] = array(2, ',', '.');          //  Brazilian Real
	$currencies['BND'] = array(2, '.', ',');          //  Brunei Dollar
	$currencies['CAD'] = array(2, '.', ',');          //  Canadian Dollar
	$currencies['KYD'] = array(2, '.', ',');          //  Cayman Islands Dollar
	$currencies['CLP'] = array(0, '', '.');           //  Chilean Peso
	$currencies['CNY'] = array(2, '.', ',');          //  China Yuan Renminbi
	$currencies['COP'] = array(0, ',', '.');          //  Colombian Peso
	$currencies['CRC'] = array(2, ',', '.');          //  Costa Rican Colon
	$currencies['HRK'] = array(2, ',', '.');          //  Croatian Kuna
	$currencies['CUC'] = array(2, '.', ',');          //  Cuban Convertible Peso
	$currencies['CUP'] = array(2, '.', ',');          //  Cuban Peso
	$currencies['CYP'] = array(2, '.', ',');          //  Cyprus Pound
	$currencies['CZK'] = array(2, '.', ',');          //  Czech Koruna
	$currencies['DKK'] = array(2, ',', '.');          //  Danish Krone
	$currencies['DOP'] = array(2, '.', ',');          //  Dominican Peso
	$currencies['XCD'] = array(2, '.', ',');          //  East Caribbean Dollar
	$currencies['EGP'] = array(2, '.', ',');          //  Egyptian Pound
	$currencies['SVC'] = array(2, '.', ',');          //  El Salvador Colon
	$currencies['ATS'] = array(2, ',', '.');          //  Euro
	$currencies['BEF'] = array(2, ',', '.');          //  Euro
	$currencies['DEM'] = array(2, ',', '.');          //  Euro
	$currencies['EEK'] = array(2, ',', '.');          //  Euro
	$currencies['ESP'] = array(2, ',', '.');          //  Euro
	$currencies['EUR'] = array(2, ',', '.');          //  Euro
	$currencies['FIM'] = array(2, ',', '.');          //  Euro
	$currencies['FRF'] = array(2, ',', '.');          //  Euro
	$currencies['GRD'] = array(2, ',', '.');          //  Euro
	$currencies['IEP'] = array(2, ',', '.');          //  Euro
	$currencies['ITL'] = array(2, ',', '.');          //  Euro
	$currencies['LUF'] = array(2, ',', '.');          //  Euro
	$currencies['NLG'] = array(2, ',', '.');          //  Euro
	$currencies['PTE'] = array(2, ',', '.');          //  Euro
	$currencies['GHC'] = array(2, '.', ',');          //  Ghana, Cedi
	$currencies['GIP'] = array(2, '.', ',');          //  Gibraltar Pound
	$currencies['GTQ'] = array(2, '.', ',');          //  Guatemala, Quetzal
	$currencies['HNL'] = array(2, '.', ',');          //  Honduras, Lempira
	$currencies['HKD'] = array(2, '.', ',');          //  Hong Kong Dollar
	$currencies['HUF'] = array(0, '', '.');           //  Hungary, Forint
	$currencies['ISK'] = array(0, '', '.');           //  Iceland Krona
	$currencies['INR'] = array(2, '.', ',');          //  Indian Rupee
	$currencies['IDR'] = array(2, ',', '.');          //  Indonesia, Rupiah
	$currencies['IRR'] = array(2, '.', ',');          //  Iranian Rial
	$currencies['JMD'] = array(2, '.', ',');          //  Jamaican Dollar
	$currencies['JPY'] = array(0, '', ',');           //  Japan, Yen
	$currencies['JOD'] = array(3, '.', ',');          //  Jordanian Dinar
	$currencies['KES'] = array(2, '.', ',');          //  Kenyan Shilling
	$currencies['KWD'] = array(3, '.', ',');          //  Kuwaiti Dinar
	$currencies['LVL'] = array(2, '.', ',');          //  Latvian Lats
	$currencies['LBP'] = array(0, '', ' ');           //  Lebanese Pound
	$currencies['LTL'] = array(2, ',', ' ');          //  Lithuanian Litas
	$currencies['MKD'] = array(2, '.', ',');          //  Macedonia, Denar
	$currencies['MYR'] = array(2, '.', ',');          //  Malaysian Ringgit
	$currencies['MTL'] = array(2, '.', ',');          //  Maltese Lira
	$currencies['MUR'] = array(0, '', ',');           //  Mauritius Rupee
	$currencies['MXN'] = array(2, '.', ',');          //  Mexican Peso
	$currencies['MZM'] = array(2, ',', '.');          //  Mozambique Metical
	$currencies['NPR'] = array(2, '.', ',');          //  Nepalese Rupee
	$currencies['ANG'] = array(2, '.', ',');          //  Netherlands Antillian Guilder
	$currencies['ILS'] = array(2, '.', ',');          //  New Israeli Shekel
	$currencies['TRY'] = array(2, '.', ',');          //  New Turkish Lira
	$currencies['NZD'] = array(2, '.', ',');          //  New Zealand Dollar
	$currencies['NOK'] = array(2, ',', '.');          //  Norwegian Krone
	$currencies['PKR'] = array(2, '.', ',');          //  Pakistan Rupee
	$currencies['PEN'] = array(2, '.', ',');          //  Peru, Nuevo Sol
	$currencies['UYU'] = array(2, ',', '.');          //  Peso Uruguayo
	$currencies['PHP'] = array(2, '.', ',');          //  Philippine Peso
	$currencies['PLN'] = array(2, '.', ' ');          //  Poland, Zloty
	$currencies['GBP'] = array(2, '.', ',');          //  Pound Sterling
	$currencies['OMR'] = array(3, '.', ',');          //  Rial Omani
	$currencies['RON'] = array(2, ',', '.');          //  Romania, New Leu
	$currencies['ROL'] = array(2, ',', '.');          //  Romania, Old Leu
	$currencies['RUB'] = array(2, ',', '.');          //  Russian Ruble
	$currencies['SAR'] = array(2, '.', ',');          //  Saudi Riyal
	$currencies['SGD'] = array(2, '.', ',');          //  Singapore Dollar
	$currencies['SKK'] = array(2, ',', ' ');          //  Slovak Koruna
	$currencies['SIT'] = array(2, ',', '.');          //  Slovenia, Tolar
	$currencies['ZAR'] = array(2, '.', ' ');          //  South Africa, Rand
	$currencies['KRW'] = array(0, '', ',');           //  South Korea, Won
	$currencies['SZL'] = array(2, '.', ', ');         //  Swaziland, Lilangeni
	$currencies['SEK'] = array(2, ',', '.');          //  Swedish Krona
	$currencies['CHF'] = array(2, '.', '\'');         //  Swiss Franc
	$currencies['TZS'] = array(2, '.', ',');          //  Tanzanian Shilling
	$currencies['THB'] = array(2, '.', ',');          //  Thailand, Baht
	$currencies['TOP'] = array(2, '.', ',');          //  Tonga, Paanga
	$currencies['AED'] = array(2, '.', ',');          //  UAE Dirham
	$currencies['UAH'] = array(2, ',', ' ');          //  Ukraine, Hryvnia
	$currencies['USD'] = array(2, '.', ',');          //  US Dollar
	$currencies['VUV'] = array(0, '', ',');           //  Vanuatu, Vatu
	$currencies['VEF'] = array(2, ',', '.');          //  Venezuela Bolivares Fuertes
	$currencies['VEB'] = array(2, ',', '.');          //  Venezuela, Bolivar
	$currencies['VND'] = array(0, '', '.');           //  Viet Nam, Dong
	$currencies['ZWD'] = array(2, '.', ' ');          //  Zimbabwe Dollar
	if ($curr == "INR") {
		return formatinr($floatcurr);
	} else {
		return number_format($floatcurr, $currencies[$curr][0], $currencies[$curr][1], $currencies[$curr][2]);
	}
}

function updateET($id, $token)
{
	$user = App\User::find($id);
	$user->external_token = $token;
	$user->save();
}

