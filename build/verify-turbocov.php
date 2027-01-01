<?php

declare(strict_types = 1);

if (extension_loaded('xdebug') || phpversion('pcov') !== '0.2.0' || !function_exists('pcov\\get_status') || pcov\get_status()['disabled_reason'] !== null) {
    fwrite(STDERR, "Expected TurboCov 0.2.0 in PCOV compatibility mode without Xdebug.\n");
    exit(1);
}

pcov\start();
$line = __LINE__;
pcov\stop();

if ((pcov\collect()[__FILE__][$line] ?? 0) <= 0) {
    fwrite(STDERR, "TurboCov did not record the probe line.\n");
    exit(1);
}
