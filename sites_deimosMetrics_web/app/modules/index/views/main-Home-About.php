<section id="about" class="why-us section-bg">
    <div class="container-fluid" data-aos="fade-up">
        <div class="row">
            <div class="col-lg-5 align-items-stretch video-box" style='background-image: url("<?php echo $BASE.'/assets/img/'.$data['Nosotros']['VideoIMG']; ?>");' data-aos="zoom-in" data-aos-delay="100">
                <a href="<?php echo $data['Nosotros']['VideoURL']; ?>" class="venobox play-btn mb-4" data-vbtype="video" data-autoplay="true"></a>
            </div>
            <div class="col-lg-7 d-flex flex-column justify-content-center align-items-stretch">
                <div class="content">
                    <h3><?php echo norm_text($data['Nosotros']['Titulo']); ?></h3>
                    <p><?php echo norm_text($data['Nosotros']['Subtitulo']); ?></p>
                </div>
                <div class="accordion-list">
                    <ul>
                        <?php
                        foreach ($data['Nosotros']['Data'] as $links) {
                            echo '
                            <li>
                                <span>'.$links['Titulo'].'</span>
                                <p>'.norm_text($links['Texto']).'</p>
                            </li>';
                        } ?>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>