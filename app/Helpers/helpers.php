<?php
use Carbon\Carbon;
if (!function_exists('formatBankAccountNumber')) {
    function formatBankAccountNumber($accountNumber) {
        // Example: Format as "1234-5678-9012-3456"
        return preg_replace('/(\d{4})(?=\d)/', '$1-', $accountNumber);
    }
}

if(!function_exists('active_class'))
{
	function active_class($url)
	{
		$current_url = url()->current();
		if($url == $current_url)
		{
			return 'active';
		}
	}
}

if(!function_exists('user'))
{
	function user()
	{
		return auth()->user();
	}
}

if(!function_exists('carbon_format'))
{
	function carbon_format($date, $format = 'd-m-Y H:i:s')
	{
		if(!is_null($date)){
			$date = Carbon::parse($date)->format($format);
			return $date;
		}else{
			return null;
		}
	}
}

