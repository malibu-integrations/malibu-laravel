<?php
require __DIR__ . '/../src/MalibuProvider.php';
if (MalibuLaravel\MalibuProvider::chatEndpoint() !== 'https://api.malibu.tech/v1/chat/completions') exit(1);
if (!str_contains(MalibuLaravel\MalibuProvider::KEYS_URL, 'ref=ghlaravel')) exit(1);
echo "OK\n";
