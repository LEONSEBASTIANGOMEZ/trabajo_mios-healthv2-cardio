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


function pagos($request,$tipo){
	$log=array();
	$modelClient 			= App\Models\Client::class;
	$modelPromise 			= App\Models\Promise::class;
	$modelQuotaPromise 		= App\Models\QuotaPromise::class;
	$modelGeneralParameter 	= App\Models\GeneralParameter::class;
	$modelPay 				= App\Models\Pay::class;
	$modelDue 				= App\Models\Due::class;
	$modelDuePromise		= App\Models\DuePromise::class;
	$DB 					= Illuminate\Support\Facades\DB::class;

	$campaign=1;
	if ($request['campaign_id']){
		$campaign=$request['campaign_id'];
	}

	$log[]="Datos de entrada= identificación:".$request['identification']." valor:".$request['value']." campaña:".$request['campaign_id'];

	$client = $modelClient::where('identification', $request['identification'])->
	where('campaign_id',$campaign)->first();
	$total_pago_gxc=0;
	$total_pago_int_mora=0;
	$total_pago_otros_conceptos=0;
	$total_pago_int_cte=0;
	$total_pago_capital=0;

	$obligation_number="";

	try{
		if($client != null){
			$log[]="Validación de cliente: true";
			Log::info("Validación de cliente: true");

			$sobrante=$request['value'];
			$texto_sobrantes="";
			$index=0;
			$mas_deudas=true;

			do {

				$index++;
				$log[]="******* Index = ".$index." ****************";
				$log[]="Dinero por distribuir ".$sobrante;
				Log::info("******* Index = ".$index." ****************");
				Log::info("Dinero por distribuir ".$sobrante);
				$promise_id=null;
				$quota_id=null;
				$due_id=null;
				$pago_gxc=0;
				$pago_int_mora=0;
				$pago_otros_conceptos=0;
				$pago_int_cte=0;
				$pago_capital=0;
				$user_id=null;
				$acumulado=0;
				$cuota_completa=false;
				$deuda_completa=false;
				$current_quota=0;

				$int_mora= 0;
				$capital= 0;
				$int_cte=0;

				$otros_conceptos= 0;
				$gxc=0;
				if (isset($request->user_id)){
					$user_id=$request->user_id;
				}

                $type_pay = $request['type_pay'];
                $id_promise='';
                $id_obligation='';
                if ((strpos($type_pay, "P") !== false) || strpos($type_pay, "p") !== false) {
                    $id_promise = sizeof(explode("P", $type_pay)) > 1 ? explode("P", $type_pay):explode("p", $type_pay);
                    $id_promise = $id_promise[1];
                } else if ((strpos($type_pay, "D") !== false) || (strpos($type_pay, "d") !== false)) {
                    $id_obligation = sizeof(explode("D", $type_pay)) > 1 ? explode("D", $type_pay):explode("d", $type_pay);
                    $id_obligation = $id_obligation[1];
                }

				// $promise = DB::table('promises')->where('client_id', $client->id)
				// ->where('promise_state_id',22)
				// ->orderByDesc('id')
				// ->first();
                $promise = DB::table('promises')->where([
                    ['client_id', $client->id],
                    ['id', $id_promise],
                    ['campaign_id',$campaign]
                ])
                ->where('promise_state_id',22)
                ->orderByDesc('id')
                ->first();

				if($promise!= null){
					$promise_id= $promise->id;

					$quota = DB::table('quota_promises')->where('promise_id',$promise_id)
						->whereIn('quota_state_id',[22,24])
						->orderBy('id')
						->first();


					if($quota != null){

						$quota_id=$quota->id;
						$log[]="Encontré la promesa ".$promise_id. " Y cuota: ".$quota_id;
						Log::info("Encontré la promesa ".$promise_id. " Y cuota: ".$quota_id);

						//$now = \Carbon\Carbon::now();

						$porcentaje_intereses_mora= 0.023;
						$porcentaje_gxc=0.238;

						// $datework = \Carbon\Carbon::createFromDate($quota->fecha_pago);
                        $datework = new DateTime($quota->fecha_pago);
                        $now      = new DateTime();

                        $dias_mora = $now->diff($datework);
                        if($dias_mora->invert == 1){
                            $dias_mora = $dias_mora->days;
                        }else{
                            $dias_mora = -$dias_mora->days;
                        }
						// $dias_mora = $now->diffInDays($datework);

                        $log[] = "$ now =>".$now->format('Y-m-d H:i:s')." $ datework=> ".$datework->format('Y-m-d H:i:s')." $ dias_mora => ".$dias_mora ;
						//$dias_mora = $dias_mora -1;

						//$log[]="Dias de mora ".$dias_mora;
						//
						$int_mora=0;
						if ($dias_mora>0){
							$log[]="dias mora= ".$dias_mora;
							Log::info("dias mora= ".$dias_mora);
                            $int_mora_cuota_actual= $quota->current_capital*$porcentaje_intereses_mora/30*$dias_mora;
							// $int_mora= $quota->current_capital*$porcentaje_intereses_mora/30*$dias_mora;


							$quotas = DB::table('quota_promises')->where('promise_id',$promise->id)
							->whereIn('quota_state_id',[22,24])
							->orderBy('id')
							->get();

							$index=0;
							foreach($quotas as $quota){
								if($index==1){
									//return $quota;
									//return $log;
									$current_capital_next_quota= $quota->current_capital;
									$quota_siguiente= $quota->id;
									$log[]="cuota siguiente= ".$quota_siguiente;
									Log::info("cuota siguiente= ".$quota_siguiente);
									//return $log;
									DB::table('quota_promises')->where('id', $quota->id)
									->update([
										'current_capital' =>$current_capital_next_quota+$int_mora_cuota_actual,
										'current_quota' => $quota->valor_cuota+$int_mora_cuota_actual,
										'intereses_moratorios' => $int_mora_cuota_actual,
									]);
								}

								$index++;
							}
						}
						$capital= $quota->current_capital;
						$int_cte=$quota->current_intereses;
						$otros_conceptos= 0;
						$gxc= $quota->current_gxc;
						$current_quota= $capital + $int_cte + $gxc + $quota->intereses_moratorios;

					}
					else{
						$log[]="Encontré la promesa ".$promise_id;
						Log::info("Encontré la promesa ".$promise_id);

						if ($sobrante < $promise->amount_paid){

							DB::table('promises')->where('id', $promise_id)
							->update([
								'amount_paid' => $promise->amount_paid - $sobrante
							]);
							$sobrante=0;
						}
						else{

							DB::table('promises')->where('id', $promise_id)
							->update([
								'promise_state_id' => 23,
								'amount_paid' => 0
							]);
							$sobrante-=$promise->amount_paid;


						}

					}

				}
				else{

					// $due = DB::table('dues')->where('client_id', $client->id)
					// ->where('state',160)
					// ->orderByDesc('id')
					// ->first();
                    $due = DB::table('dues')->where('client_id', $client->id)
					->where([
                        ['state',186],
                        ['obligation',$id_obligation],
                        ['campaign_id',$campaign]
                    ])
					->orderByDesc('id')
					->first();

					if($due != null){
						//$request['value']
						$due_id=$due->id;
						$log[]="Encontré la deuda ".$due_id;
						Log::info("Encontré la deuda ".$due_id);
						$now = \Carbon\Carbon::now();
						$porcentaje_intereses_mora= 0.023;
						$porcentaje_gxc=0.238;
						$datework = \Carbon\Carbon::createFromDate($due->punishment_date);
						//$now = Carbon::now();
						$dias_mora = $now->diffInDays($datework);
						$int_mora= $due->capital_balance*$porcentaje_intereses_mora/30*$dias_mora;
						$capital= $due->capital_balance;
						$int_cte=$due->int_cte;
						$otros_conceptos= $due->other_concepts;
						$gxc= ($capital+$int_cte+$int_mora+$otros_conceptos)*$porcentaje_gxc;
					}
				}
				$log[]="Cuota completa ".$cuota_completa;
				Log::info("Cuota completa ".$cuota_completa);
				if ($sobrante>=$gxc){
					$sobrante-=$gxc;

					$pago_gxc=$gxc;

					if (($sobrante-$acumulado) >= $int_mora){
						$sobrante-=$int_mora;
						$pago_int_mora=$int_mora;
						if ($sobrante >= $otros_conceptos){
							$sobrante-=$otros_conceptos;
							$pago_otros_conceptos=$otros_conceptos;
							if ($sobrante >= $int_cte){
								$sobrante-=$int_cte;
									$pago_int_cte=$int_cte;
								if ($sobrante >= $capital){
									$sobrante-=$capital;
									$pago_capital=$capital;
									$cuota_completa=true;
								}
								else{
									$pago_capital=$sobrante;
									$sobrante=0;
									//$acumulado=$request['value'];
								}
							}
							else{
								$pago_int_cte=$sobrante;
								$sobrante=0;
							}
						}
						else{
							$pago_int_cte=$sobrante;
							$sobrante=0;
						}
					}
					else{

						$pago_int_mora=$sobrante;
						$sobrante=0;
					}
				}
				else{
					$pago_gxc=$sobrante;
					$sobrante= 0;
				}
				$log[]="Valores por aplicar:";
				Log::info("Valores por aplicar:");
				$log[]="gxc ".$gxc;
				Log::info("gxc ".$gxc);
				$log[]="int_mora ".$int_mora;
				Log::info("int_mora ".$int_mora);
				$log[]="otros_conceptos ".$otros_conceptos;
				Log::info("otros_conceptos ".$otros_conceptos);
				$log[]="int_cte ".$int_cte;
				Log::info("int_cte ".$int_cte);
				$log[]="capital ".$capital;
				Log::info("capital ".$capital);

				$log[]="Valores aplicados:";
				Log::info("Valores aplicados:");
				$log[]="Pago gxc ".$pago_gxc;
				Log::info("Pago gxc ".$pago_gxc);
				$log[]="pago_int_mora ".$pago_int_mora;
				Log::info("pago_int_mora ".$pago_int_mora);
				$log[]="pago_otros_conceptos ".$pago_otros_conceptos;
				Log::info("pago_otros_conceptos ".$pago_otros_conceptos);
				$log[]="pago_int_cte ".$pago_int_cte;
				Log::info("pago_int_cte ".$pago_int_cte);
				$log[]="pago_capital ".$pago_capital;
				Log::info("pago_capital ".$pago_capital);
				$log[]="nuevo sobrante ".$sobrante;
				Log::info("nuevo sobrante ".$sobrante);
				if($quota_id!=null && $cuota_completa){

                    $quota_promise_select = DB::table('quota_promises')->find($quota_id);
                    $promise_select = DB::table('promises')->find($quota_promise_select->promise_id);
					$log[] = ["tipo de negociacion ->".$promise_select->type_negotiation_id];
                    if ($quota_promise_select->numero_cuota == 2 && $promise_select->type_negotiation_id == 36) {
                        DB::table('dues')->where('new_due_id',$promise_select->id)
                        ->update([
                            'state' => 188
                        ]);
                    }
                    $log[] = "descripcion CC, CUOTA COMPLETA, numero de cuota".$quota_promise_select->numero_cuota;

					$monto_pagado= $pago_gxc+$pago_int_mora+$pago_otros_conceptos+$pago_int_cte+$pago_capital;
					$quota_promise_general=DB::table('quota_promises')->where('id', $quota_id)->first();
					$monto_pagado_original=$quota_promise_general->monto_pagado;
					$quota_promise=DB::table('quota_promises')->where('id', $quota_id);
					$quota_promise->update([
						'quota_state_id' => 23,
						'current_capital' =>0,
						'current_gxc' =>0,
						'current_capital' =>0,
						'current_intereses' =>0,
						'current_intereses_moratorios' =>0,
						'current_otros_conceptos' => $otros_conceptos-$pago_otros_conceptos,
						'current_quota' =>0,
						'monto_pagado' =>$monto_pagado_original+$monto_pagado
					]);
                    $log[] = "pago_gxc =>".$pago_gxc." ,pago_int_mora =>".$pago_int_mora." ,pago_otros_conceptos =>".$pago_otros_conceptos
                    ." ,pago_int_cte =>".$pago_int_cte." ,pago_capital =>".$pago_capital;
                    $log[] = "La sumatoria de lo anterior es igual a la variable $ monto_pagado =>".$monto_pagado;
                    $log[] = "La variable $ monto_pagado_original =>".$monto_pagado_original." El cual es quota_promise_general->monto_pagado =>".$quota_promise_general->monto_pagado;

					$log[]="Se aplica a quota y cuota completa.  cambio de estado a 23 y current_capital,current_gxc, current_capital, current_intereses,current_intereses_moratorios y current_quota igual a cero ";
					Log::info("Se aplica a quota y cuota completa.  cambio de estado a 23 y current_capital,current_gxc, current_capital, current_intereses,current_intereses_moratorios y current_quota igual a cero ");
					$quota = DB::table('quota_promises')->where('promise_id',$promise->id)
						->whereIn('quota_state_id',[22,24])
						->orderBy('id')
						->first();
					if($quota == null){
						$promesa=DB::table('promises')->where('id',$promise->id);
						$promesa->update([
							'promise_state_id' => 23
						]);
						$log[]="Se cambia el estado de la promesa $promise->id a 23";
						Log::info("Se cambia el estado de la promesa $promise->id a 23");

					}
					/*$dues = DB::table('due_promise')->where('promise_id',$promise->id);
					foreach($dues as $due){
						$deuda=DB::table('dues')->where('id',$due->promise_id);
						$deuda->update([
							'state' => 23
						]);
						$log[]="Se cambia el estado de la deuda $due->promise_id a 23";

					}*/
				}
				else if($quota_id!=null && !$cuota_completa){
					$monto_pagado= $pago_gxc+$pago_int_mora+$pago_otros_conceptos+$pago_int_cte+$pago_capital;
					$cuota_original=DB::table('quota_promises')->where('id', $quota_id)->first();
					$monto_pagado_original=$cuota_original->monto_pagado;
					$cuota=DB::table('quota_promises')->where('id', $quota_id)->first();
					//dd();
                    $porcentaje_min_cumplido = DB::table('parameters')->where([['type','PRO'],['foreign_value_id',1]])->value('default_value');
                    $monto_min_cumplido = DB::table('parameters')->where([['type','PRO'],['foreign_value_id',3]])->value('default_value');

                    $porcentaje_sobrante = 100-((($monto_pagado_original+$monto_pagado)*100)/$cuota->current_quota);

                    $monto_sobrante = $cuota->current_quota-($monto_pagado_original+$monto_pagado);

                    $log[] = "pago_gxc =>".$pago_gxc." ,pago_int_mora =>".$pago_int_mora." ,pago_otros_conceptos =>".$pago_otros_conceptos
                    ." ,pago_int_cte =>".$pago_int_cte." ,pago_capital =>".$pago_capital;
                    $log[] = "La sumatoria de lo anterior es igual a la variable $ monto_pagado =>".$monto_pagado;
                    $log[] = "La variable $ monto_pagado_original =>".$monto_pagado_original." El cual es $ cuota_original->monto_pagado =>".$cuota_original->monto_pagado;

					$log[] = ["porcentaje_sobrante->".$porcentaje_sobrante." porcentaje_min_cumplido->".$porcentaje_min_cumplido." monto_sobrante->".$monto_sobrante." monto_min_cumplido->".$monto_min_cumplido];

                    if($porcentaje_sobrante <= $porcentaje_min_cumplido || $monto_sobrante <= $monto_min_cumplido) {
                        $log[]="porcentaje_sobrante = ".$porcentaje_sobrante.", porcentaje_min_cumplido = ".$porcentaje_min_cumplido.", monto_sobrante =".$monto_sobrante.", monto_min_cumplido = ".$monto_min_cumplido;
                        Log::info("porcentaje_sobrante = ".$porcentaje_sobrante.", porcentaje_min_cumplido = ".$porcentaje_min_cumplido.", monto_sobrante =".$monto_sobrante.", monto_min_cumplido = ".$monto_min_cumplido);
                        $monto_pagado= $pago_gxc+$pago_int_mora+$pago_otros_conceptos+$pago_int_cte+$pago_capital;
                        $quota_promise_general=DB::table('quota_promises')->where('id', $quota_id)->first();
                        $monto_pagado_original=$quota_promise_general->monto_pagado;
                        $quota_promise=DB::table('quota_promises')->where('id', $quota_id);
                        $quota_promise->update([
                            'quota_state_id' => 23,
                            'current_capital' =>0,
                            'current_gxc' =>0,
                            'current_capital' =>0,
                            'current_intereses' =>0,
                            'current_intereses_moratorios' =>0,
                            'current_otros_conceptos' => $otros_conceptos-$pago_otros_conceptos,
                            'current_quota' =>0,
                            'monto_pagado' =>$monto_pagado_original+$monto_pagado
                        ]);
                        $log[]="Se aplica a quota y cuota completa.  cambio de estado a 23 y current_capital,current_gxc, current_capital, current_intereses,current_intereses_moratorios y current_quota igual a cero ";
                        Log::info("Se aplica a quota y cuota completa.  cambio de estado a 23 y current_capital,current_gxc, current_capital, current_intereses,current_intereses_moratorios y current_quota igual a cero ");
                        $quota = DB::table('quota_promises')->where('promise_id',$promise->id)
                            ->whereIn('quota_state_id',[22,24])
                            ->orderBy('id')
                            ->first();
                        if($quota == null){
                            $promesa=DB::table('promises')->where('id',$promise->id);
                            $promesa->update([
                                'promise_state_id' => 23
                            ]);
                            $log[]="Se cambia el estado de la promesa $promise->id a 23";
                            Log::info("Se cambia el estado de la promesa $promise->id a 23");

                        }
                    }else{
                        // $log[] = ["aqui->>> cuota_id ".$cuota->id];
                        // if($cuota->count() > 0){
							$current_cuota_actual = ($capital-$pago_capital)+($gxc-$pago_gxc)+($int_cte-$pago_int_cte)+($quota->intereses_moratorios-$pago_int_mora)+($otros_conceptos-$pago_otros_conceptos);
							$log[] = ["current_cuota_actual" => $current_cuota_actual];
							DB::table('quota_promises')->where('id', $quota_id)
							->update([
                            // $cuota->update([
                                'quota_state_id' => 22,
                                'current_capital' =>$capital-$pago_capital,
                                'current_gxc' =>$gxc-$pago_gxc,
                                'current_intereses' =>$int_cte-$pago_int_cte,
                                'current_intereses_moratorios' => $quota->intereses_moratorios-$pago_int_mora,
                                'current_otros_conceptos' => $otros_conceptos-$pago_otros_conceptos,
                                'current_quota' =>$current_cuota_actual,
                                'monto_pagado'  =>$monto_pagado_original+$monto_pagado
                            ]);
                        // }
                        //return $cuota;

                        $cuota=DB::table('quota_promises')->where('id', $quota_id)->first();

                        $dato_capital=$capital-$pago_int_mora;
                        $dato_gxc=$gxc-$pago_gxc;
                        $dato_int_cte=$int_cte-$pago_int_cte;
                        $dato_int_mora=$int_mora-$pago_int_mora;
                        $dato_current_quota=$current_quota;
                        $log[]="Se aplica a quota: $quota_id y cuota incompleta.  cambio de estado sigue en 22 y current_capital:$dato_capital,current_gxc:$dato_gxc, current_intereses:$dato_int_cte,current_intereses_moratorios:$dato_int_mora y current_quota:$dato_current_quota ";
                        Log::info("Se aplica a quota: $quota_id y cuota incompleta.  cambio de estado sigue en 22 y current_capital:$dato_capital,current_gxc:$dato_gxc, current_intereses:$dato_int_cte,current_intereses_moratorios:$dato_int_mora y current_quota:$dato_current_quota ");
                    }
				}
				else if ($promise_id!=null){
					if ($sobrante <= $promise->amount_paid){
                        $porcentaje_min_cumplido = DB::table('parameters')->where([['type','PRO'],['foreign_value_id',1]])->value('default_value');
                        $monto_min_cumplido = DB::table('parameters')->where([['type','PRO'],['foreign_value_id',3]])->value('default_value');
                        $porcentaje_sobrante = 100-((($sobrante)/$promise->amount_paid)*100);
                        $monto_sobrante = $promise->amount_paid-$sobrante;
                        $log[] = ["porcentaje_sobrante->".$porcentaje_sobrante." porcentaje_min_cumplido->".$porcentaje_min_cumplido." monto_sobrante->".$monto_sobrante." monto_min_cumplido->".$monto_min_cumplido];
                        if($porcentaje_sobrante <= $porcentaje_min_cumplido || $monto_sobrante <= $monto_min_cumplido) {
                            DB::table('promises')->where('id', $promise_id)
                            ->update([
                                'promise_state_id' => 23,
                                'amount_paid' => $promise->amount_paid
                            ]);
                            $sobrante-=$promise->amount_paid;

                            $log[]="Se aplica a promesa: $promise_id y amount_paid: $promise->amount_paid Cambia a estado 23";
                            Log::info("Se aplica a promesa: $promise_id y amount_paid: $promise->amount_paid Cambia a estado 23");
                        }else{
                            DB::table('promises')->where('id', $promise_id)
                            ->update([
                                'amount_paid' => $promise->amount_paid - $sobrante
                            ]);
                            $sobrante=0;
                            $dato_monto_pagado=$promise->amount_paid - $sobrante;
                            $log[]="Se aplica a promesa: $promise_id y amount_paid: $dato_monto_pagado";
                            Log::info("Se aplica a promesa: $promise_id y amount_paid: $dato_monto_pagado");
                        }
					}
					else{
						DB::table('promises')->where('id', $promise_id)
						->update([
							'promise_state_id' => 23,
							'amount_paid' => $promise->amount_paid
						]);
						$sobrante-=$promise->amount_paid;

						$log[]="Se aplica a promesa: $promise_id y amount_paid: $promise->amount_paid Cambia a estado 23";
						Log::info("Se aplica a promesa: $promise_id y amount_paid: $promise->amount_paid Cambia a estado 23");
					}
				}
				else if($due_id!=null && $cuota_completa){
					DB::table('dues')->where('id', $due_id)
					->update([
						'state' => 188,
						'current_capital_balance' => 0,
						'current_int_cte' => 0,
						'current_other_concepts' => 0,
					]);
					$obligation_number.=",".$due_id;
					$log[]="Se aplica a deuda: $due_id y current_capital_balance,current_int_cte y current_other_concepts se hacen igual a cero. Cambia a estado 188";
					Log::info("Se aplica a deuda: $due_id y current_capital_balance,current_int_cte y current_other_concepts se hacen igual a cero. Cambia a estado 188");

				}
				else if($due_id!=null){

					$total_pago= $pago_capital+$pago_int_cte+$pago_otros_conceptos;

                    $dato_current_capital_balance=$capital -$pago_capital;
                    $log[] = ["pago capital -> ".$pago_capital];
					$dato_current_int_cte=$int_cte - $pago_int_cte;
					$dato_current_other_concepts=$otros_conceptos - $pago_otros_conceptos;
                    $dato_current_gxc = $gxc-$pago_gxc;

                    $porcentaje_min_cumplido = DB::table('parameters')->where([['type','PRO'],['foreign_value_id',2]])->value('default_value');
                    $monto_min_cumplido = DB::table('parameters')->where([['type','PRO'],['foreign_value_id',4]])->value('default_value');

                    $porcentaje_sobrante = 100-(($pago_capital/$capital)*100);
                    $monto_sobrante = $capital-$pago_capital;
                    $log[] = ["porcentaje_sobrante->".$porcentaje_sobrante." porcentaje_min_cumplido->".$porcentaje_min_cumplido." monto_sobrante->".$monto_sobrante." monto_min_cumplido->".$monto_min_cumplido];
                    if($porcentaje_sobrante <= $porcentaje_min_cumplido || $monto_sobrante <= $monto_min_cumplido) {
                        DB::table('dues')->where('id', $due_id)
                        ->update([
                            'state' => 188,
                            'current_capital_balance' => 0,
                            'current_int_cte' => 0,
                            'current_other_concepts' => 0,
                            'current_gxc' => 0
                        ]);
                        $obligation_number.=",".$due_id;
                        $log[]="Se aplica a deuda: $due_id y current_capital_balance,current_int_cte y current_other_concepts se hacen igual a cero. Cambia a estado 188";
                        Log::info("Se aplica a deuda: $due_id y current_capital_balance,current_int_cte y current_other_concepts se hacen igual a cero. Cambia a estado 188");
                    }else{
                        DB::table('dues')->where('id', $due_id)
                        ->update([
                            'state' => 186,
                            'current_capital_balance' => $dato_current_capital_balance,
                            'current_int_cte' => $dato_current_int_cte,
                            'current_other_concepts' => $dato_current_other_concepts,
                            'current_gxc' => $dato_current_gxc
                        ]);

                        $log[]="Se aplica a deuda: $due_id y current_capital_balance: $dato_current_capital_balance, current_int_cte:$dato_current_int_cte y current_other_concepts:$dato_current_other_concepts se hacen igual a cero. Cambia a estado 186";
                        Log::info("Se aplica a deuda: $due_id y current_capital_balance: $dato_current_capital_balance, current_int_cte:$dato_current_int_cte y current_other_concepts:$dato_current_other_concepts se hacen igual a cero. Cambia a estado 186");
                    }
				}
				else{
					$mas_deudas=false;
					$log[]="No hay más deudas";
					Log::info("No hay más deudas");
				}

				$total_pago_gxc += $pago_gxc;
				$total_pago_int_mora += $pago_int_mora;
				$total_pago_otros_conceptos += $pago_otros_conceptos;
				$total_pago_int_cte += $pago_int_cte;
				$total_pago_capital += $pago_capital;

				$log[]="Total pagos aplicados parciales= total_pago_gxc:$total_pago_gxc, total_pago_int_mora:$total_pago_int_mora, total_pago_otros_conceptos:$total_pago_otros_conceptos, total_pago_int_cte:$total_pago_int_cte, total_pago_capital:$total_pago_capital";
				Log::info("Total pagos aplicados parciales= total_pago_gxc:$total_pago_gxc, total_pago_int_mora:$total_pago_int_mora, total_pago_otros_conceptos:$total_pago_otros_conceptos, total_pago_int_cte:$total_pago_int_cte, total_pago_capital:$total_pago_capital");

			} while ($sobrante>0 && $mas_deudas);

			$payment_type= $tipo == 0 ? "SOAP SERVICE" : "IMPORTADO";
			$promise_id=null;
			if($promise!=null){
				$promise_id=$promise->id;
			};
			$dataPay = [
				"client_id" 			=> $client->id,
				"campaign_id" 			=> "1",
				"promise_id" 			=> $promise_id,
				"pay_date" 				=> \Carbon\Carbon::parse($request['date'])->toDatetimeString(),
				"pay_type_id" 			=> $tipo == 0 ? "158" : "159",
				"pay_register_date" 	=> \Carbon\Carbon::now(),
				"payment_institution" 	=> $request['office'] != '' ? $payment_type.' - '.$request['office'] : $payment_type,
				"user_id" 			    =>$user_id,
				"obligation_number" 	=> $obligation_number,
				"mount_to_pay" 		    => $request['value'],
				"pay_capital" 			=> $total_pago_capital,
				"pay_gxc" 				=> $total_pago_gxc,
				"pay_int_cte" 			=> $total_pago_int_cte,
				"pay_int_overdue" 		=> $total_pago_int_mora,
				"pay_other_concepts" 	=> $total_pago_otros_conceptos
			];



			$fecha_pago= \Carbon\Carbon::now();
			/*if($request['date']!=null){
				$fecha_pago= \Carbon\Carbon::parse($request['date'])->toDatetimeString();
			}*/
			$pay= new App\Models\Pay();

			$pay->client_id= 			$client->id;

			$pay->campaign_id= 			"1";
			$pay->promise_id= 			$promise_id;
			$pay->pay_date= 			\Carbon\Carbon::parse($request['date'])->toDatetimeString();
			$pay->pay_type_id= 			$tipo == 0 ? "158" : "159";
			$pay->pay_register_date= 	$fecha_pago;

			$pay->payment_institution= 	$request['office'] != '' ? $payment_type.' - '.$request['office'] : $payment_type;
			$pay->user_id= 				$user_id;
			$pay->obligation_number= 	$obligation_number;
			$pay->mount_to_pay= 		$request['value'];
			$pay->pay_capital= 			$total_pago_capital;
			$pay->pay_gxc= 				$total_pago_gxc;
			$pay->pay_int_cte= 			$total_pago_int_cte;
			$pay->pay_int_overdue= 		$total_pago_int_mora;
			$pay->clasification_id= 1;
			$pay->due_id= 1;
			$pay->save();
			$log[]="Se guarda el pago:$pay->id";
			Log::info("Se guarda el pago:$pay->id");
			$log[]="Fin de la función";
			Log::info("Fin de la función");

			Log::info("Ejecutado exitosamente");

			//dd("Hola");
			/*$DB::table('pays')->insert([
				"client_id" 			=> $client->id,
				"campaign_id" 			=> "1",
				"promise_id" 			=> $promise->id,
				"pay_date" 				=> \Carbon\Carbon::createFromDate($request['date']),
				"pay_type_id" 			=> $tipo == 0 ? "158" : "159",
				"pay_register_date" 	=> $now->toDatetimeString(),
				"payment_institution" 	=> $request['office'] != '' ? $payment_type.' - '.$request['office'] : $payment_type,
				"user_id" 				=> $user_id,
				"obligation_number" 	=> $obligation_number,
				"mount_to_pay" 			=> $request['value'],
				"pay_capital" 			=> $total_pago_capital,
				"pay_gxc" 				=> $total_pago_gxc,
				"pay_int_cte" 			=> $total_pago_int_cte,
				"pay_int_overdue" 		=> $total_pago_int_mora,
				"clasification_id" 		=> 1,
				"due_id"				=> 1

			]);*/

				//return $log;
			return array(
				'response' 	=> json_encode(200),
				'texto' 	=> "Registro guardado exitosamente sobraron $".$sobrante,
				'log'		=> $log
			);

		}else{
			$log[]="Validación de cliente: false";
			Log::info("Validación de cliente: false");

			return array(
				'response' 	=> json_encode(400),
				'texto' 	=> json_encode('El cliente con numero de identificacion : '.$request['identification'].' y campana numero : '.$campaign.' no existe.'),
				'log'		=> $log
			);
		}
	}
	catch (\Throwable $th) {
		Log::info("Error".$th);
		return array(
			'response' 	=> json_encode(500),
			'texto' 	=> json_encode('Ocurrio un error al intentar crear el recurso. Detalle:  '.$th),
			'log'		=> $log
		);
	}

}




//SOAP-SERVER FUNCTION
/*function APP_SOAP_INTERES($request,$tipo=0){
	$modelClient 			= App\Models\Client::class;
	$modelPromise 			= App\Models\Promise::class;
	$modelQuotaPromise 		= App\Models\QuotaPromise::class;
	$modelGeneralParameter 	= App\Models\GeneralParameter::class;
	$modelPay 				= App\Models\Pay::class;
	$DB 					= Illuminate\Support\Facades\DB::class;

	$client = $modelClient::where('identification', $request['identification'])->first();

	try{
		if($client != null){
			$promise = $modelPromise::where('client_id', $client->id)
				->where('promise_state_id',22)
				->orderByDesc('id')
				->first();

			if($promise != null){
				$quota = $modelQuotaPromise::where('promise_id',$promise->id)
					// ->where('aplicacion_gxc',0)
					->whereIn('quota_state_id',[22,24])
					->orderBy('id')
					->first();

				$request_simulator=[
					'tipo'                      => $promise->type_negotiation_id,
					'numero_cuotas'             => $promise->quota_quantity,
					'valor_capital'             => $promise->due_promise[0]->capital_balance,
					'fecha_inicio_pago'         => $promise->pay_date,
					'porcentaje_condonacion'    => $promise->forgiveness_percentage
				];

				$dataSimulator 	= calculateAmortization($request_simulator);
				$payment_id		= $modelGeneralParameter::where('general_parameter_type_id',3)->get();
				$payment_type 	= '';
				$ima			= (floatval($modelGeneralParameter::where('id',150)->get()[0]->description)/12) / 100;

				switch ($promise->type_negotiation_id) {
					case 34:
						$data = [
							'monto_pagado'        	=> $request['value'],
							'aplicacion_gxc'        => $dataSimulator[0]['aplicacion_gxc'],
							'aplicacion_intereses'  => $dataSimulator[0]['aplicacion_intereses'],
							'aplicacion_capital'    => $dataSimulator[0]['aplicacion_capital'],
							'dias_mora'             => 0,
							'intereses_moratorios'  => 0,
							'quota_state_id'  		=> 23,
						];
						$mount_to_pay = $request['value'];
						break;
					case 35 or "35":
					case 36 or "36":
						for ($i=0; $i < count($dataSimulator); $i++) {
							if($dataSimulator[$i]['numero_cuota'] == $quota->numero_cuota){
								if($request['value'] < $dataSimulator[$i]['valor_cuota'] || $request['value'] < $quota->valor_cuota){
									return array(
										'response' 	=> json_encode(400),
										'texto' 	=> json_encode('El valor de la cuota es menor al establecido')
									);
								}

								$APLgxc     = $dataSimulator[$i]['aplicacion_gxc'];
								$APLinteres = $dataSimulator[$i]['aplicacion_intereses'];
								$APLcapital = $dataSimulator[$i]['aplicacion_capital'];

								$diaMora = $DB::table('quota_promises')
									->select($DB::raw("DATEDIFF(fecha_pago, CURDATE()) * -1 as days_arrears"))
									->where('id',$quota->id)
									->orderBy('id')
									->first();

								$mount_to_pay 	= $dataSimulator[$i]['valor_cuota'];
								$APLim          = $diaMora->days_arrears > 0 ? 15 : 0;
								$APLim          = $diaMora->days_arrears > 0 ? (round($APLcapital * $ima / 30 * $diaMora->days_arrears)) : 0;
								$capital        = $request['value'] > $dataSimulator[$i]['valor_cuota'] ? ($request['value'] - $dataSimulator[$i]['valor_cuota']) : 0;
								$proximaCuota   = $APLim > 0 ? ($dataSimulator[$i]['valor_cuota'] + $APLim) : 0;
								$proximaCuota   = $capital > 0 ? ($proximaCuota - $capital) : $proximaCuota;

								try {
									if($proximaCuota > 0 && isset($dataSimulator[$i+1]['numero_cuota'])){
										$modelQuotaPromise::where('promise_id', $promise->id)
										->where('numero_cuota',$dataSimulator[$i+1]['numero_cuota'])
										->update([
												'valor_cuota' => $proximaCuota,
												'aplicacion_capital' => $capital,
										]);
									}else if($proximaCuota > 0){
										$modelQuotaPromise::where('id', $quota->id)
										->update([
											'valor_cuota' => $proximaCuota
										]);
									}
								} catch (\Throwable $th) {
									return array(
										'response' 	=> json_encode(500),
										'texto' 	=> json_encode('Ocurrio un error al guardar el calculo de las proximas cuotas. Detalle: '.$th)
									);
								}

								$data = [
									'monto_pagado'        	=> $request['value'],
									'aplicacion_gxc'        => $APLgxc,
									'aplicacion_intereses'  => $APLinteres,
									'aplicacion_capital'    => $APLcapital,
									'dias_mora'             => $diaMora->days_arrears > 0 ? $diaMora->days_arrears : 0,
									'intereses_moratorios'  => $APLim,
									'quota_state_id'  		=> 23,
								];

								break;
							}
						}
						break;
					default:
						break;
				}

				for ($i=0; $i < count($payment_id); $i++) {
					if($request['payment_id'] != ''){
						if(intval($request['payment_id']) == $payment_id[$i]->id){
							$payment_type = $payment_id[$i]->description;
						}
					}else{
						break;
					}
				}

				$now = \Carbon\Carbon::now();

				$dataPay = [
					"client_id" 			=> $client->id,
					"campaign_id" 			=> "1",
					"promise_id" 			=> $promise->id,
					"pay_date" 				=> \Carbon\Carbon::parse($request['date'])->toDatetimeString(),
					"pay_type_id" 			=> $tipo == 0 ? "158" : "159",
					"pay_register_date" 	=> $now->toDatetimeString(),
					"mount_to_pay" 			=> $mount_to_pay,
					"payment_institution" 	=> $request['office'] != '' ? $payment_type.' - '.$request['office'] : $payment_type
				];

				try {
					$modelQuotaPromise::where('id', $quota->id)->update($data);
					$modelPay::create($dataPay);
					return array(
						'response' 	=> json_encode(200),
						'texto' 	=> "Registro guardado exitosamente"
					);
				} catch (\Throwable $th) {
					return array(
						'response' 	=> json_encode(500),
						'texto' 	=> "Ocurrio un error al guardar el pago. Detalle: ".$th
					);
				}
			}else{
				return array(
					'response' 	=> json_encode(400),
					'texto' 	=> json_encode('El numero de documento '.$request['identification'].' no tiene promesas asociadas.')
				);
			}
		}else{
			return array(
				'response' 	=> json_encode(400),
				'texto' 	=> json_encode('El cliente con numero de identificacion : '.$request['identification'].' no existe.')
			);
		}
	}
	catch (\Throwable $th) {
		return array(
			'response' 	=> json_encode(500),
			'texto' 	=> json_encode('Ocurrio un error al intentar crear el recurso. Detalle:  '.$th)
		);
	}
}*/

function APP_SOAP_INTERES($request,$tipo=0){
	return pagos($request,$tipo);
}

function pagos_importado($request){
	return pagos($request,1);
}

function interestArrears(){
	$modelPromise 			= App\Models\Promise::class;
	$modelQuotaPromise 		= App\Models\QuotaPromise::class;
	$controllerSimulator	= App\Http\Controllers\PayController::class;
	$modelGeneralParameter 	= App\Models\GeneralParameter::class;
	$DB 					= Illuminate\Support\Facades\DB::class;

	$promise = $modelPromise::whereRaw(
			'(promise_state_id = 22 OR promise_state_id = 24) AND
			(type_negotiation_id = 35 OR type_negotiation_id = 36)'
		)->get();

	for ($i=0; $i < count($promise); $i++) {
		$quota = $modelQuotaPromise::where('promise_id',$promise[$i]->id)
			->where('quota_state_id',22)
			->orWhere('quota_state_id',24)
			->orderBy('id')
			->first();

		$request_simulator=[
			'tipo'                      => $promise[$i]->type_negotiation_id,
			'numero_cuotas'             => $promise[$i]->quota_quantity,
			'valor_capital'             => $promise[$i]->due_promise[0]->capital_balance,
			'fecha_inicio_pago'         => $promise[$i]->pay_date,
			'porcentaje_condonacion'    => $promise[$i]->forgiveness_percentage
		];

		$dataSimulator 	= $controllerSimulator::simulator($request_simulator);
		$ima			= (floatval($modelGeneralParameter::where('id',148)->get()[0]->description)/12) / 100;

		for ($j=0; $j < count($dataSimulator); $j++) {
			if($dataSimulator[$j]['numero_cuota'] == $quota->numero_cuota){
				$APLgxc     = $dataSimulator[$j]['aplicacion_gxc'];
				$APLinteres = $dataSimulator[$j]['aplicacion_intereses'];
				$APLcapital = $dataSimulator[$j]['aplicacion_capital'];

				$diaMora = $DB::table('quota_promises')
					->select($DB::raw("DATEDIFF(fecha_pago, CURDATE()) * -1 as days_arrears"))
					->where('id',$quota->id)
					->orderBy('id')
					->first();

				$diffMonth = $DB::table('quota_promises')
					->select($DB::raw("PERIOD_DIFF( DATE_FORMAT(CURDATE(),'%Y%m'),DATE_FORMAT(fecha_pago,'%Y%m')) AS diffMonth"))
					->where('id',$quota->id)
					->orderBy('id')
					->first();

				$APLim = $diaMora->days_arrears > 0 ? round($APLcapital * $ima / 30 * $diaMora->days_arrears) : 0;

				$data = [
					'aplicacion_gxc'        => $APLgxc,
					'aplicacion_intereses'  => $APLinteres,
					'aplicacion_capital'    => $APLcapital,
					'dias_mora'             => $diaMora->days_arrears > 0 ? $diaMora->days_arrears : 0,
					'intereses_moratorios'  => $APLim,
					'quota_state_id'  		=> $diffMonth > 0 ? 24 : 22,
				];
				break;
			}
		}

		try {
			$modelQuotaPromise::where('id', $quota->id)->update($data);
			if($data['quota_state_id'] == 24){
				$modelPromise::where('id',$promise[$i]->id)->update(['promise_state_id' => 24]);
			}
		} catch (\Throwable $th) {
			return  "Ocurrio un error al calcular los intereses de mora. Detalle : ".$th;
		}
	}
}

/*
 * Validación para la creación de listados
 * @author Yanelis Sardoth Blanchar
 * @todo 9 de mayo de 2021
 *
 * @param  string
 * @return string cadena sin acentos ni espacios en blanco
 */
function eliminar_acentos_espacios($cadena){

		//Reemplazamos ' '
		$cadena = str_replace(
			' ',
			'_',
			$cadena
			);


		//Reemplazamos la A y a
		$cadena = str_replace(
		array('Á', 'À', 'Â', 'Ä', 'á', 'à', 'ä', 'â', 'ª'),
		array('A', 'A', 'A', 'A', 'a', 'a', 'a', 'a', 'a'),
		$cadena
		);

		//Reemplazamos la E y e
		$cadena = str_replace(
		array('É', 'È', 'Ê', 'Ë', 'é', 'è', 'ë', 'ê'),
		array('E', 'E', 'E', 'E', 'e', 'e', 'e', 'e'),
		$cadena );

		//Reemplazamos la I y i
		$cadena = str_replace(
		array('Í', 'Ì', 'Ï', 'Î', 'í', 'ì', 'ï', 'î'),
		array('I', 'I', 'I', 'I', 'i', 'i', 'i', 'i'),
		$cadena );

		//Reemplazamos la O y o
		$cadena = str_replace(
		array('Ó', 'Ò', 'Ö', 'Ô', 'ó', 'ò', 'ö', 'ô'),
		array('O', 'O', 'O', 'O', 'o', 'o', 'o', 'o'),
		$cadena );

		//Reemplazamos la U y u
		$cadena = str_replace(
		array('Ú', 'Ù', 'Û', 'Ü', 'ú', 'ù', 'ü', 'û'),
		array('U', 'U', 'U', 'U', 'u', 'u', 'u', 'u'),
		$cadena );

		//Reemplazamos la N, n, C y c
		$cadena = str_replace(
		array('Ñ', 'ñ', 'Ç', 'ç'),
		array('N', 'n', 'C', 'c'),
		$cadena
		);

		return $cadena;
	}
function PayAmortization($tasa, $nper, $va){
	$InteresPrestamo    = $tasa / 12 / 100;
	$InteresPrestamoDos = $InteresPrestamo + 1;
	$InteresPrestamoDos = pow($InteresPrestamoDos, -$nper);
	$CuotaMensual       = ($InteresPrestamo * $va) / (1 - $InteresPrestamoDos);
	return $CuotaMensual;
}

function calculateAmortization($request){
	$data=array();

	$capital= $request['valor_capital'];
	$condonacion= $request['porcentaje_condonacion'];
	$cuotas= $request['numero_cuotas'];
	$porcentaje_condonacion=$condonacion/100;

	$valor_acuerdo=$capital*$porcentaje_condonacion;

	$aplicacion_capital=0;

	if ($request['tipo']==34){
		$cuota=1;
		$intereses=0.238;

		$porcentaje_condonacion=$condonacion/100;
		$valor_gc= ($capital*$porcentaje_condonacion*$intereses)+($capital*$porcentaje_condonacion);
		$valor_cuota=$valor_gc;
		$aplicacion_gxc= $valor_cuota-($valor_cuota/(1+$intereses));
		$aplicacion_intereses=0;
		$data[] = [
			"numero_cuota"         => $cuota,
			"fecha_pago"           => $request['fecha_inicio_pago'],
			"valor_acuerdo"        => $valor_gc,
			"valor_cuota"          => $valor_cuota,//se envia el id de ciudad para que se consuma el endpoint de ciudades y así se traiga el departamento correspondient,
			"aplicacion_gxc"       => $aplicacion_gxc,
			"aplicacion_intereses" => $aplicacion_intereses,//se envia 1 si esta activo o 0 si esta inactiv,
			"aplicacion_capital"   => $valor_cuota-$aplicacion_gxc,
			"dias_mora"            => 0,
			"iva"                  => 0,
			"intereses_moratorios" => 0
		];
	}
	else if ($request['tipo']==35){
		$InteresNominalAnual = 19.2;
		$PlazoEnMeses        = $request['numero_cuotas'];
		$ValorAcuerdo        = $request['valor_capital']*($request['porcentaje_condonacion']/100);
		$FechaInicioPago     = date("Y-m-d",strtotime($request['fecha_inicio_pago']));
		$ValorCuota = (PayAmortization($InteresNominalAnual, $PlazoEnMeses, $ValorAcuerdo) * 0.238) + PayAmortization($InteresNominalAnual, $PlazoEnMeses, $ValorAcuerdo);
		$aplicacion_gxc = $ValorCuota-($ValorCuota/1.238);
		for ($i=0; $i < $PlazoEnMeses ; $i++) {
			$aplicacion_intereses = $ValorAcuerdo/12*($InteresNominalAnual/100);
			$aplicacion_capital = $ValorCuota - $aplicacion_gxc - $aplicacion_intereses;
			$FechaPago = date("Y-m-d",strtotime($FechaInicioPago."+ $i month"));
			$data[] = [
				"numero_cuota"         => $i+1,
				"fecha_pago"           => $FechaPago,
				"valor_acuerdo"        => round($ValorAcuerdo),
				"valor_cuota"          => round($ValorCuota),//se envia el id de ciudad para que se consuma el endpoint de ciudades y así se traiga el departamento correspondient,
				"aplicacion_gxc"       => round($aplicacion_gxc),
				"aplicacion_intereses" => round($aplicacion_intereses),//se envia 1 si esta activo o 0 si esta inactiv,
				"aplicacion_capital"   => round($aplicacion_capital),
				"dias_mora"            => 0,
				"iva"                  => 0,
				"intereses_moratorios" => 0
			];

			$ValorAcuerdo = $ValorAcuerdo - $aplicacion_capital;
		}
	}
	else{

		$FechaInicioPago          = date("Y-m-d",strtotime($request['fecha_inicio_pago']));//date("d/m/Y",strtotime($request->fecha_inicio_pago));
		$gac                      = 23.80/100;

		$CapitalIncial            = $request['valor_capital']; //$request->valor_capital;
		$DescuentoAplicarPolitica = $request['porcentaje_condonacion']/100; //$request->porcentaje_condonacion/100;
		$valorTotalCobrar         = (($CapitalIncial-($CapitalIncial*$DescuentoAplicarPolitica))*$gac)+(($CapitalIncial-($CapitalIncial*$DescuentoAplicarPolitica)));
		$ValorCapital             = $valorTotalCobrar/1.238;
		$PlazoEnMeses             = $request['numero_cuotas'];//$request->numero_cuotas;
		$InteresNominalAnual      = 19.2;
		$ValorGastoPorCobranza    = $ValorCapital*$gac;

		$ValorTotalCuota          = PayAmortization($InteresNominalAnual, $PlazoEnMeses, $valorTotalCobrar);
		$ValorCuotaCapital        = PayAmortization($InteresNominalAnual, $PlazoEnMeses, $ValorCapital);
		$ValorCuotaGac            = PayAmortization($InteresNominalAnual, $PlazoEnMeses, $ValorGastoPorCobranza);


		$DeudaInicial        = $CapitalIncial;
		$DeudaInicialCapital = $ValorCapital;
		$DeudaInicialGac     = $ValorGastoPorCobranza;

		for ($i=0; $i < $PlazoEnMeses ; $i++) {
			$FechaPago                     = date("d/m/Y",strtotime($FechaInicioPago."+ $i month"));
			$AplicacionCuotaCapitalInteres = $DeudaInicialCapital/12*($InteresNominalAnual/100);
			$AplicacionCuotaCapitalCapital = $ValorCuotaCapital - $AplicacionCuotaCapitalInteres;

			$AplicacionCuotaGacInteres     = $DeudaInicialGac/12*($InteresNominalAnual/100);
			$AplicacionCuotaCapitalGac     = $ValorCuotaGac - $AplicacionCuotaGacInteres;

			$TotalAplicarCapital           = $AplicacionCuotaCapitalCapital + $AplicacionCuotaCapitalGac;
			$TotalAplicarIntereses         = $AplicacionCuotaCapitalInteres + $AplicacionCuotaGacInteres;

			$data[] = ["numero_cuota"                       => $i+1
						, "FechaPago"                       => $FechaPago
						, "DeudaInicial"                    => round($DeudaInicial)
						, "valor_cuota"                     => round($ValorTotalCuota)
						, "valor_acuerdo"                   => round($DeudaInicialCapital)
						, "DeudaInicalGac"                  => round($DeudaInicialGac)
						, "ValorCuota"                      => round($ValorCuotaCapital)
						, "ValorCuotaCapital"               => round($ValorCuotaCapital)
						, "aplicacion_capital"              => round($AplicacionCuotaCapitalCapital)
						, "aplicacion_intereses"            => round($AplicacionCuotaCapitalInteres)
						, "aplicacion_gxc"                  => round($ValorCuotaGac)
						, "AplicacionCuotaCapitalGac"       => round($AplicacionCuotaCapitalGac)
						, "AplicacionCuotaGac"              => round($AplicacionCuotaGacInteres)
						, "TotalAplicarCapital"             => round($TotalAplicarCapital)
						, "TotalAplicarIntereses"           => round($TotalAplicarIntereses)
						, "dias_mora"                       => 0
						, "iva"                             => 0
						, "intereses_moratorios"            => 0
			];

			$DeudaInicial        = $DeudaInicial - $ValorCuotaCapital;
			$DeudaInicialCapital = $DeudaInicialCapital - $AplicacionCuotaCapitalCapital;
			$DeudaInicialGac     = $DeudaInicialGac - $AplicacionCuotaCapitalGac;
		}
	}
	if($request['tipo']==34 || $request['tipo']==35){
		return $data;
	}
	else{
		$respuesta= array_slice($data, ($request['from_page']-1)*$request['per_page'], $request['per_page']);
		return $respuesta;
	}
}
