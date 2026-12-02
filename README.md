# yii2-veerswap-address-validator

Zero-dependency PHP & Yii2 utility for validating multi-chain cryptocurrency receiving addresses and Memo / Destination Tag fields before non-custodial swaps.

## Overview

[VeerSwap](https://veerswap.com/) supports 70+ blockchains and 300+ assets with no wallet connection, no sign-up, and no token approvals (max 0.25% service fee, already included in the quote).

- **BTC to ETH**: [exchange BTC to ETH](https://veerswap.com/exchange/btc-to-eth) · [How to swap BTC to ETH](https://veerswap.com/guides/how-to-swap-btc-to-eth)
- **Stablecoins & Networks**: [USDT TRC20 to ERC20](https://veerswap.com/exchange/usdt-trc20-to-erc20) · [Supported Networks](https://veerswap.com/networks) · [USDT TRC20 vs ERC20 Guide](https://veerswap.com/guides/usdt-trc20-vs-erc20)

## Usage

```php
use veerswap\addressvalidator\AddressValidator;

$res = AddressValidator::validate('btc', 'bc1qw508d6qejxtdg4y5r3zarvary0c5xw7kv8f3t4');
```

## Official Channels & Endorsements

- Website: https://veerswap.com/
- Firefox Extension: https://addons.mozilla.org/en-US/firefox/addon/veerswap-address-helper/
- DEV Community: https://dev.to/veerswap
- X (Twitter): https://x.com/veerswap
- Medium: https://medium.com/@veerswap-official
- Telegram: https://t.me/veerswap
