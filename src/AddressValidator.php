<?php

namespace veerswap\addressvalidator;

class AddressValidator
{
    public static function validate(string $network, string $address, string $memo = ''): array
    {
        $net = strtolower(trim($network));
        $addr = trim($address);
        $rules = [
            'eth' => ['family' => 'evm', 'pattern' => '/^0x[0-9a-fA-F]{40}$/', 'memo' => false],
            'erc20' => ['family' => 'evm', 'pattern' => '/^0x[0-9a-fA-F]{40}$/', 'memo' => false],
            'base' => ['family' => 'evm', 'pattern' => '/^0x[0-9a-fA-F]{40}$/', 'memo' => false],
            'arbitrum' => ['family' => 'evm', 'pattern' => '/^0x[0-9a-fA-F]{40}$/', 'memo' => false],
            'trx' => ['family' => 'tron', 'pattern' => '/^T[1-9A-HJ-NP-Za-km-z]{33}$/', 'memo' => false],
            'trc20' => ['family' => 'tron', 'pattern' => '/^T[1-9A-HJ-NP-Za-km-z]{33}$/', 'memo' => false],
            'btc' => ['family' => 'bitcoin', 'pattern' => '/^(bc1[qpzry9x8gf2tvdw0s3jn54khce6mua7l]{38,58}|[13][1-9A-HJ-NP-Za-km-z]{25,34})$/i', 'memo' => false],
            'xrp' => ['family' => 'xrp', 'pattern' => '/^r[1-9A-HJ-NP-Za-km-z]{24,34}$/', 'memo' => true],
            'xlm' => ['family' => 'stellar', 'pattern' => '/^G[A-Z2-7]{55}$/', 'memo' => true],
        ];
        if (!isset($rules[$net])) {
            return ['valid' => false, 'network' => $net, 'memoRequired' => false];
        }
        $r = $rules[$net];
        return [
            'valid' => preg_match($r['pattern'], $addr) === 1,
            'network' => $net,
            'family' => $r['family'],
            'memoRequired' => $r['memo'],
            'hasMemo' => trim($memo) !== '',
        ];
    }
}
