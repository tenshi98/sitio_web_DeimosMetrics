<section id="services" class="services">
    <div class="container" data-aos="fade-up">
        <div class="section-title">
            <h2><?php echo norm_text($data['Servicios']['Titulo']); ?></h2>
            <p><?php echo norm_text($data['Servicios']['Subtitulo']); ?></p>
        </div>
        <div class="row">
            <?php
            //variable
            $aos = 1;
            //se recorren los servicios
            foreach ($data['Servicios']['Data'] as $links) {
                //Solo si enlace existe
                if(isset($links['Tittle'])&&$links['Tittle']!=''){
                    echo '
                    <div class="col-lg-4 col-md-6 d-flex align-items-stretch" data-aos="zoom-in" data-aos-delay="'.$aos.'00">
                        <div class="icon-box">
                            <div class="icon"><i class="'.$links['Icon'].'"></i></div>
                            <h4><a href="">'.$links['Tittle'].'</a></h4>
                            <p>'.norm_text($links['Text']).'</p>
                        </div>
                    </div>';
                    //se suma
                    $aos++;
                }
            } ?>
        </div>
    </div>
</section>