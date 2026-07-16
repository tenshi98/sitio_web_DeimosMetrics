<?php
/*******************************************************************************************************************/
/*                                              Se define la clase                                                 */
/*******************************************************************************************************************/
class main extends ControllerWeb {

    /******************************************************************************/
    //Constructor
    public function __construct(){
        /*=========== Se instancian los datos ===========*/
        $mailSender    = new MailSender();
        /*=========== Se instancian los datos ===========*/
        parent::__construct($mailSender);
    }

    /******************************************************************************/
    /*                                  VISTAS                                    */
    /******************************************************************************/
    /******************************************************************************/
    //Vista - Index
    public function index($f3){

        /******************************/
        //Se agregan datos
        $Sliders = [
            ['Img' => 'slide-1.jpg','Tittle' => 'Welcome to Multi','Text' => 'Ut velit est quam dolor ad a aliquid qui aliquid.','Link' => '','LinkText' => '',],
            ['Img' => 'slide-2.jpg','Tittle' => 'Welcome to Multi','Text' => 'Ut velit est quam dolor ad a aliquid qui aliquid.','Link' => '','LinkText' => '',],
            ['Img' => 'slide-3.jpg','Tittle' => 'Welcome to Multi','Text' => 'Ut velit est quam dolor ad a aliquid qui aliquid.','Link' => '','LinkText' => '',],
        ];
        /******************************/
        //Se agregan datos
        $Servicios = [
            'Titulo'      => 'Servicios',
            'Subtitulo'   => 'Somos expertos en',
            'Data'        => [
                ['Icon' => 'bx bxl-dribbble', 'Tittle' => 'Servicios de Calibración',                          'Text' => 'Calibramos en 5 magnitudes metrologicas conforme a normas nacionales e internacionales.'],
                ['Icon' => 'bx bxl-dribbble', 'Tittle' => 'Servicio de Calificación y Validación de equipos',  'Text' => 'Verificamos que tus equipos operen correctamente en condiciones reales, garantizando el cumplimiento normativo.'],
                ['Icon' => 'bx bxl-dribbble', 'Tittle' => 'Comercialización de productos',                     'Text' => 'Pesas patrón individuales y en Kit (acero inoxidable y fundición), Instrumentos de medición.'],
            ],
        ];
        /******************************/
        //Se agregan datos
        $VarCalib = [
            'Titulo'      => 'Variables',
            'Subtitulo'   => 'Variables que calibramos',
            'Data'        => [
                [
                    'Titulo'    => 'Masa',
                    'Subtitulo' => '',
                    'IMG'       => 'testimonials-1.jpg',
                    'Data'      => [
                        ['Link' => '','ID' => '','Texto' => 'Basculas y Balanzas',],
                        ['Link' => '','ID' => '','Texto' => 'Pesas Patron',],
                    ]
                ],
                [
                    'Titulo'    => 'Presion',
                    'Subtitulo' => '',
                    'IMG'       => 'testimonials-1.jpg',
                    'Data'      => [
                        ['Link' => '','ID' => '','Texto' => 'Medidores de Presion',],
                    ]
                ],
                [
                    'Titulo'    => 'Volumen',
                    'Subtitulo' => '',
                    'IMG'       => 'testimonials-1.jpg',
                    'Data'      => [
                        ['Link' => '','ID' => '','Texto' => 'Aparatos volumetricos a presion',],
                        ['Link' => '','ID' => '','Texto' => 'Material volumetrico de vidrio',],
                    ]
                ],
                [
                    'Titulo'    => 'Temperatura',
                    'Subtitulo' => '',
                    'IMG'       => 'testimonials-1.jpg',
                    'Data'      => [
                        ['Link' => '','ID' => '','Texto' => 'Medidores de Temperatura',],
                        ['Link' => '','ID' => '','Texto' => 'Bloques de pozo seco',],
                        ['Link' => '','ID' => '','Texto' => 'Medios isotermicos',],
                    ]
                ],
                [
                    'Titulo'    => 'Humedad Relativa',
                    'Subtitulo' => '',
                    'IMG'       => 'testimonials-1.jpg',
                    'Data'      => [
                        ['Link' => '','ID' => '','Texto' => 'Medidores de condiciones ambientales',],
                    ]
                ],
            ],
        ];
        /******************************/
        //Se agregan datos
        $CTA[1] = [
            'Titulo'    => 'Descarga Nuestro Catálogo',
            'Subtitulo' => '',
            'Link'      => 'https://drive.google.com/file/d/1qfuNSVYB3B-yVAJ91lGCQUfxbIkmnvzU/view?usp=drivesdk',
            'LinkText'  => 'Catalogo',
        ];
        $CTA[2] = [
            'Titulo'    => 'Nosotros',
            'Subtitulo' => 'En Metrologia S.A.S contamos con acreditacion vigente a la fecha',
            'Link'      => '',
            'LinkText'  => '',
        ];
        /******************************/
        //Se agregan datos
        $Nosotros = [
            'Titulo'    => 'Acreditacion Onac',
            'Subtitulo' => '',
            'VideoIMG'  => 'why-us.jpg',
            'VideoURL'  => 'https://youtu.be/EbLxkWVkzV4?si=H9g3jg9mHFoaqrfo',
            'Data'      => [
                ['Titulo' => 'Opciones de servicio flexibles',        'Texto' => '<strong>Ofrecemos una variedad de servicios:</strong> recogida y entrega, servicio en su sitio o envío hacia y desde nuestros laboratorios.',],
                ['Titulo' => 'Calidad, trazabilidad, acreditación',   'Texto' => 'Los sistemas de calidad de METROLOGÍA GLOBAL cumplen con la norma ISO 9001 y contamos con la acreditación ISO/IEC 17025 con un diversificado alcance útil en las industrias a las que servimos. Nuestros sistemas de gestión de calidad documentados, auditados externamente y monitoreados internamente superan los requisitos de ISO/IEC 17025.',],
                ['Titulo' => 'Múltiples ubicaciones del laboratorio', 'Texto' => 'Contamos con puntos físicos estratégicos en las regiones más importantes del país, liderados por personal experto en metrología. Gracias a nuestra capacidad logística y a más de <strong>120 toneladas de pesas patrón</strong>, ofrecemos una respuesta rápida, eficiente y con cobertura nacional.',],
            ]
        ];
        /******************************/
        //Se agregan datos
        $Footer = [
            'Titulo'      => 'Contacto',
            'Subtitulo'   => 'Contáctanos por los siguientes medios',
            'Pie'         => 'Todos los derechos reservados.',
            'socialLinks' => [
                ['class'  => 'twitter',   'iclass' => 'bi bi-twitter',   'Link'   => ''],
                ['class'  => 'facebook',  'iclass' => 'bi bi-facebook',  'Link'   => ''],
                ['class'  => 'instagram', 'iclass' => 'bi bi-instagram', 'Link'   => ''],
                ['class'  => 'linkedin',  'iclass' => 'bi bi-linkedin',  'Link'   => ''],
            ],
            'FooterLinksTitulo' => 'Enlaces de Interes',
            'FooterLinks' => [
                ['iclass' => 'bx bx-chevron-right', 'Link' => '', 'Text' => 'Home'],
                ['iclass' => 'bx bx-chevron-right', 'Link' => '', 'Text' => 'Home'],
                ['iclass' => 'bx bx-chevron-right', 'Link' => '', 'Text' => 'Home'],
            ],
            'FooterServicesTitulo' => 'Servicios',
            'FooterServices' => [
                ['iclass' => 'bx bx-chevron-right', 'Link' => '', 'Text' => 'Home'],
                ['iclass' => 'bx bx-chevron-right', 'Link' => '', 'Text' => 'Home'],
                ['iclass' => 'bx bx-chevron-right', 'Link' => '', 'Text' => 'Home'],
            ],
        ];

        //Datos enviados a la pagina
        $f3->data = [
            /*=========== Datos de la Pagina ===========*/
            'PageTitle'       => 'Metro Global',
            'PageSlogan'      => 'Metrologia Global',
            'PageDescription' => 'Metrologia Global',
            'PageAuthor'      => ConfigAPP::SOFTWARE['SoftwareName'],
            'PageKeywords'    => ConfigAPP::SOFTWARE['SoftwareName'],
            'PageVideoURL'    => '',
            'PageURL'         => 'https://web.example.cl/',
            'PageDomain'      => 'web.example.cl',
            'PagePreview'     => 'https://web.example.cl/assets/img/PagePreview.jpg',
            'PageDirection'   => 'Cra. 43A #61-Sur 152<br> Alto Las Flores<br> Sabaneta, Antioquia',
            'PagePhone'       => '+1 5589 55488 55',
            'PageEmail'       => 'contacto@deimosmetrics.com',
            'SystemURL'       => 'https://clientes.example.cl/',
            'Sliders'         => $Sliders,
            'Servicios'       => $Servicios,
            'VarCalib'        => $VarCalib,
            'CTA'             => $CTA,
            'Nosotros'        => $Nosotros,
            'Footer'          => $Footer,
        ];

        //Se instancia la vista
        $view = new View;
        echo $view->render('../app/templates/header.php');                                 // Header
        echo $view->render('../'.$this->returnRutaVista(__DIR__, 'app').'/main-Home.php'); // Vista
        echo $view->render('../app/templates/footer.php');                                 // Footer
    }

    /******************************************************************************/
    //Ver datos
    public function View($f3, $params){

        /******************************/
        //Se genera la query
        $ViewData[1] = [
            'ModalTitle'        => '1°C',
            'Subtitulo'         => 'Monitoreo de temperatura.',
            'Contenido1_Titulo' => 'Monitoreo de temperatura en tiempo real.',
            'Contenido1_Texto'  => '1°C es un sistema de monitoreo basado en tecnología IoT (internet de las cosas) que permite monitorear y obtener <strong>trazabilidad</strong> de las variables críticas de ambientes controlados, tales como <strong>cámaras de frigoríficos y líneas de proceso</strong>. Optimiza los recursos para dar mayor vida útil al equipamiento de frío',
            'Contenido2_Titulo' => 'IoT - Internet de las cosas',
            'Contenido2_Texto'  => 'Hacemos <strong>inteligente</strong> tu equipamiento de frío. Conectándolo a internet podrás monitorear desde cualquier lugar la <strong>temperatura y humedad en tiempo real</strong>. Adicionalmente, te entregamos un equipo de telemetría extra para medir el <strong>consumo eléctrico</strong> en tiempo real de una cámara de frío.',
            'Contenido2_IMG'    => 'view_1_1.png',

            'porHacerTitulo'    => '¿Qué puedes hacer con 1°C?',
            'porHacerPuntos'    => [
                ['Icono' => 'bi bi-pc-display-horizontal', 'Titulo' => 'Monitorear',   'Texto' => 'Desde cualquier lugar podrás saber en TIEMPO REAL qué cámara está en condiciones óptimas y cuáles no.',],
                ['Icono' => 'bi bi-bar-chart',             'Titulo' => 'Trazabilidad', 'Texto' => 'Esencial para dar un respaldo frente a auditorías internas o solicitudes de clientes sobre T° de almacenaje.',],
                ['Icono' => 'bi bi-broadcast-pin',         'Titulo' => 'Sensores',     'Texto' => 'Utilizamos sensores digitales con calibración única al vacío. Miden temperatura desde -40°C a +80°C.',],
                ['Icono' => 'bi bi-bell',                  'Titulo' => 'Alertas',      'Texto' => 'Te alertamos directamente al correo y/o al Whatsapp para mejorar la gestión.',],
            ],

            'CaracteristicasTitulo' => 'Funciones',
            'CaracteristicasPuntos' => [
                ['Titulo' => 'La información que quieras a tu alcance','Texto' => 'Monitorea interactivamente desde donde quiera que estés. ¡Descarga gráficos y datos cuándo lo necesites!',                                  'IMG' => 'view_1_2.png',],
                ['Titulo' => 'Las alertas cuando más lo necesites',    'Texto' => '1°C, puede generar alertas cuando se detecten temperaturas fuera del rango permitido. Te enviamos un Whatsapp directamente a tu telefono', 'IMG' => 'view_1_3.jpg',],
            ],
        ];
        $ViewData[2] = [
            'ModalTitle'        => 'Agro-Checking',
            'Subtitulo'         => 'Ventiladores contra heladas.',
            'Contenido1_Titulo' => '',
            'Contenido1_Texto'  => '',
            'Contenido2_Titulo' => '',
            'Contenido2_Texto'  => '',
            'Contenido2_IMG'    => '',

            'porHacerTitulo'    => '',
            'porHacerPuntos'    => [
                ['Icono' => 'asd','Titulo' => 'qwer','Texto' => 'asdasd',],
            ],

            'CaracteristicasTitulo' => '',
            'CaracteristicasPuntos' => [
                ['Titulo' => 'qwer','Texto' => 'asdasd','IMG' => 'asdasd',],
            ],
        ];
        $ViewData[3] = [
            'ModalTitle'        => 'Agro-Weather',
            'Subtitulo'         => '',
            'Contenido1_Titulo' => '',
            'Contenido1_Texto'  => '',
            'Contenido2_Titulo' => '',
            'Contenido2_Texto'  => '',
            'Contenido2_IMG'    => '',

            'porHacerTitulo'    => '',
            'porHacerPuntos'    => [
                ['Icono' => 'asd','Titulo' => 'qwer','Texto' => 'asdasd',],
            ],

            'CaracteristicasTitulo' => '',
            'CaracteristicasPuntos' => [
                ['Titulo' => 'qwer','Texto' => 'asdasd','IMG' => 'asdasd',],
            ],
        ];
        $ViewData[4] = [
            'ModalTitle'        => 'Power-Crane',
            'Subtitulo'         => 'Maquinaria de alto tonelaje.',
            'Contenido1_Titulo' => 'Monitoreo de maquinaria de alto tonelaje',
            'Contenido1_Texto'  => 'Power-Crane es un sistema de monitoreo basado en tecnología IoT (internet de las cosas) que permite monitorear las variables críticas de una grúa de construcción. Además, permite visualizar el trabajo REAL realizado por el operario (Horario real de trabajo en obra). Todo esto a través de sensores que son conectados al equipamiento (telemetría)',
            'Contenido2_Titulo' => 'IoT - Internet de las cosas',
            'Contenido2_Texto'  => 'Power-Crane es una plataforma web que procesa información entregada por los sensores conectados a las grúas. También conocido como telemetría, el IoT, consta de hacer inteligente una grúa de construcción conectándola a internet, monitorear remotamente los KPI’s en tiempo real y apagar/encender remotamente éstas. Finalmente, se muestra la información en un dashboard e informes para tomar decisiones rápidas y efectivas',
            'Contenido2_IMG'    => 'view_4_1.png',

            'porHacerTitulo'    => '¿Qué puedes hacer con Power-Crane?',
            'porHacerPuntos'    => [
                ['Icono' => 'bi bi-pie-chart', 'Titulo' => 'Dashboard',      'Texto' => 'Cada grúa tiene su propio panel para monitorear desde nuestra plataforma web',],
                ['Icono' => 'bi bi-people',    'Titulo' => 'Trabajo real',   'Texto' => 'Podrás ver las horas trabajadas efectivas del operario, y así evitar malentendidos',],
                ['Icono' => 'bi bi-power',     'Titulo' => 'Apagado remoto', 'Texto' => 'Podrás apagar y/o encender remotamente cada una',],
                ['Icono' => 'bi bi-bell',      'Titulo' => 'Alertas',        'Texto' => 'Recibe en tu correo y plataforma web todos los parámetros fuera de rango',],
            ],

            'CaracteristicasTitulo' => 'Decisiones rápidas; ahorra tiempo',
            'CaracteristicasPuntos' => [
                ['Titulo' => 'Obtén trazabilidad', 'Texto' => 'Registra el comportamiento de cada motor (elevación, carro y giro) en sus tres fases. Además, puedes consultar por trazabilidad del voltaje en el tiempo.',                                             'IMG' => 'view_4_3.png',],
                ['Titulo' => 'Tiempo de uso',      'Texto' => 'Registra el tiempo de uso de cada motor en un tiempo determinado que tú elijas. Esto se calcula en base al consumo eléctrico que leen los sensores que instalamos.',                                    'IMG' => 'view_4_4.png',],
                ['Titulo' => 'Ciclos componentes', 'Texto' => 'En la plataforma, se registra la cantidad de horas y/o ciclos de cada contactor para determinar el cumplimiento de su vida útil. Además, se configura una alerta para prever una mantención a tiempo ', 'IMG' => 'view_4_5.png',],
            ],
        ];
        $ViewData[5] = [
            'ModalTitle'        => 'Power-Energy',
            'Subtitulo'         => 'Monitoreo eléctrico',
            'Contenido1_Titulo' => 'Monitoreo consumo eléctrico',
            'Contenido1_Texto'  => '<strong>¿Sabes cuánto consumes al mes? ¿Te gustaría poder gestionar el mismo mes el consumo eléctrico de tu planta y en tiempo real?</strong><br>Power-Energy es un sistema de <strong>monitoreo de consumo eléctrico en tiempo real</strong> para la planta completa y por cada maquinaria, pudiendo obtener el consumo por <strong>centro de costo</strong>. Además, el sistema Power-Energy entrega información valiosa para gestionar la <strong>eficiencia eléctrica</strong>, podrás ver consumo eléctrico del mes actual y mes anterior; Peaks de consumo eléctrico, demanda máxima de suministro del mes actual y 12 meses anteriores; potencia observada y voltaje de líneas trifásicas.',
            'Contenido2_Titulo' => 'IoT - Internet de las cosas',
            'Contenido2_Texto'  => 'Conectamos a internet el panel eléctrico general de la planta y el de cada maquinaria productiva. Esto, gracias a nuestro propios equipos de telemetría no invasivos que tienen su propia conexión y comunicación a internet. Lo más interesante es que puedes revisar los KPI’s en la plataforma web <strong>¡Y desde cualquier punto del país!</strong>',
            'Contenido2_IMG'    => 'view_5_1.png',

            'porHacerTitulo'    => '¿Qué puedes hacer con Power-Energy?',
            'porHacerPuntos'    => [
                ['Icono' => 'bi bi-pc-display-horizontal', 'Titulo' => 'Monitorear',   'Texto' => 'Desde cualquier computador y cualquier punto del país',],
                ['Icono' => 'bi bi-pencil-square',         'Titulo' => 'Revisar KPIs', 'Texto' => 'Revisa en tiempo real si se están cumpliendo los consumos y peaks.',],
                ['Icono' => 'bi bi-bell',                  'Titulo' => 'Alertas',      'Texto' => 'Crea alertas de parámetros fuera de rango. EJ: Consumo mes sobre X kW/h',],
            ],

            'CaracteristicasTitulo' => '',
            'CaracteristicasPuntos' => [
                ['Titulo' => 'Dashboard panel general o equipo en particular', 'Texto' => 'asdasd','IMG' => 'view_5_2.png',],
                ['Titulo' => '¿Sabes cuánto estás consumiendo en el mes?',     'Texto' => 'asdasd','IMG' => 'view_5_3.png',],
                ['Titulo' => '¿Demanda máxima suministrada? Aquí está',        'Texto' => 'asdasd','IMG' => 'view_5_4.png',],
                ['Titulo' => 'También, potencia en hora punta',                'Texto' => 'asdasd','IMG' => 'view_5_5.png',],
                ['Titulo' => 'Revisa la potencia observada',                   'Texto' => 'asdasd','IMG' => 'view_5_6.png',],
            ],
        ];

        //Datos enviados a la pagina
        $f3->data = [
            'ViewData' => $ViewData[$params['id']],
        ];

        //Se instancia la vista
        $view = new View;
        echo $view->render('../'.$this->returnRutaVista(__DIR__, 'app').'/main-View.php'); // Vista
    }

    /******************************************************************************/
    //Envio de correo por SMTP (solo un correo, con uno o varios receptores)
    public function sendMail($f3){
        /************************************************/
        //Se crea cadena de mensaje
        $Cadena  = '';
        if (!empty($_POST['Nombre'])) {    $Cadena .= 'Nombre: '.htmlspecialchars($_POST['Nombre'], ENT_QUOTES, 'UTF-8');}
        if (!empty($_POST['Email'])) {     $Cadena .= '<br/>Email:'.htmlspecialchars($_POST['Email'], ENT_QUOTES, 'UTF-8');}
        if (!empty($_POST['Mensaje'])) {   $Cadena .= '<br/>Mensaje:'.htmlspecialchars($_POST['Mensaje'], ENT_QUOTES, 'UTF-8');}

        /************************************************/
        //se genera el POST
        $arrData = [
            'Hacia'   => 'contacto@deimosmetrics.com',
            'Asunto'  => 'Contacto Web',
            'Mensaje' => $Cadena,
        ];
        /******************************/
        //Se genera la query
        $query = [
            'data'      => 'Asunto,Hacia,Mensaje',
            'template'  => 1,
            'Post'      => $arrData,
        ];
        /******************************/
        //Datos del correo
        $UserData = [
            'Sistema_IMGLogo'   => '',
            'Sistema_Direccion' => 'Cra. 43A #61-Sur 152<br> Alto Las Flores<br> Sabaneta, Antioquia',
            'Sistema_Email'     => 'contacto@deimosmetrics.com',
            'Social_X'          => '',
            'Social_Facebook'   => '',
            'Social_Instagram'  => '',
            'Social_Linkedin'   => '',
            'baseUrl'           => $f3->get('BASE')
        ];

        //Ejecuto la query
        echo $this->Base_SMTPMail($f3, $query, $UserData);
    }

    /******************************************************************************/
    //Pagina de error
    public function error404($f3){

        //Datos enviados a la pagina
        $f3->data = [
            /*=========== Datos de la Pagina ===========*/
            'PageTitle'       => 'Página de error',
            'PageDescription' => 'Página de error',
            'PageAuthor'      => ConfigAPP::SOFTWARE['SoftwareName'],
            'PageKeywords'    => ConfigAPP::SOFTWARE['SoftwareName'],
        ];

        //Se instancia la vista
        $view = new View;
        echo $view->render('../app/templates/error404.php'); // pagina
    }

}