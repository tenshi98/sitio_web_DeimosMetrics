<?php
/*******************************************************************************************************************/
/*                                              Se define la clase                                                 */
/*******************************************************************************************************************/
class ConfigAPP{

    //Datos del Software
    const SOFTWARE = [
        'SoftwareName'    => 'Deimos Metrics',                                             //Nombre del software
        'SoftwareSlogan'  => 'Digitaliza tus procesos, simplifica tu camino al progreso',  //Slogan del software
        'CompanyName'     => 'Deimos Metrics',                                             //Nombre de la compañia
        'CompanyEmail'    => 'contacto@deimosmetrics.com',                                 //Email de la compañia
        'CompanyCredits'  => '',                                                           //Creditos
        'URL'             => 'https://deimosmetrics.com',      //URL
    ];

    //Configuracion de la aplicacion
    const APP = [
        'N_MaxItems'      => 10000,  //Numero maximo de registros sin paginar
    ];

}
