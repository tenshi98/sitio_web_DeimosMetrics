<?php
/*******************************************************************************************************************/
/*                                              Se define la clase                                                 */
/*******************************************************************************************************************/
class ConfigToken{

    const JWT = [
        'TOKEN_AUTHENTICATION' => true, // (boolean) - enable/disable token authentication
        'SECRET_KEY'           => '', // (string) secret key for token encryption
        'TIME_TO_LIVE'         => 86400, // (int) seconds  - token life time
    ];

    const ENCODE_KEYS = [
        'KEY_1' => '',
    ];

}
