<section id="testimonials" class="testimonials section-bg">
    <div class="container" data-aos="fade-up">
        <div class="section-title">
            <h2><?php echo norm_text($data['Servicios']['Titulo']); ?></h2>
            <p><?php echo norm_text($data['Servicios']['Subtitulo']); ?></p>
        </div>
        <div class="testimonials-slider swiper" data-aos="fade-up" data-aos-delay="100">
            <div class="swiper-wrapper">
                <?php
                //se recorren los servicios
                foreach ($data['VarCalib']['Data'] as $links) {
                    //Solo si enlace existe
                    if(isset($links['Titulo'])&&$links['Titulo']!=''){
                        echo '
                        <div class="swiper-slide">
                            <div class="testimonial-wrap">
                                <div class="testimonial-item">
                                    <img src="'.$BASE.'/assets/img/calibraciones/'.$links['IMG'].'" class="testimonial-img" alt="">';
                                    echo '<h3>'.$links['Titulo'].'</h3>';
                                    if(isset($links['Subtitulo'])&&$links['Subtitulo']!=''){echo '<h4>'.norm_text($links['Subtitulo']).'</h4>';}
                                    echo '<ul>';
                                        foreach ($links['Data'] as $links) {
                                            //Solo si enlace existe
                                            if(isset($links['Texto'])&&$links['Texto']!=''){
                                                if(isset($links['Link'])&&$links['Link']!=''){
                                                    echo '<li><i class="bx "></i> <a href="'.$links['Link'].'">'.norm_text($links['Texto']).'</a></li>';
                                                }else{
                                                    echo '<li><i class="bx "></i> <a onclick="ViewFeature('.$links['ID'].')">'.norm_text($links['Texto']).'</a></li>';
                                                }
                                            }
                                        }
                                    echo '
                                    </ul>
                                </div>
                            </div>
                        </div>';
                    }
                } ?>
            </div>
            <div class="swiper-pagination"></div>
        </div>
    </div>
</section>