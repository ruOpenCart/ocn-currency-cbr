<?php
// php tests/rates.php — only local XML fixtures.
use Opencart\System\Library\Extension\OcnCurrencyCbr\Cbr;

require dirname(__DIR__) . '/ocn_currency_cbr.ocmod/system/library/cbr.php';

$xml = '<ValCurs Date="29.02.2024"><Valute><CharCode>ABC</CharCode><Nominal>100</Nominal><Value>1 250,50</Value></Valute></ValCurs>';

if (Cbr::parse($xml) !== ['date' => '2024-02-29', 'rates' => ['RUB' => 1.0, 'ABC' => 12.505]]) {
	throw new RuntimeException('Invalid conversion of nominal or value');
}

foreach ([
	str_replace('29.02.2024', '29.02.2025', $xml),
	str_replace('100', '100oops', $xml),
	str_replace('1 250,50', '150oops', $xml),
	str_replace('1 250,50', '1 2', $xml),
	str_replace('1 250,50', '0', $xml)
] as $invalid) {
	try {
		Cbr::parse($invalid);
		throw new RuntimeException('Accepted malformed rate');
	} catch (RuntimeException $e) {
		if ($e->getCode() !== Cbr::ERROR_FORMAT) {
			throw $e;
		}
	}
}

echo "Currency rate validation passed.\n";
