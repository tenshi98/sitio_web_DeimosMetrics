<section id="hero">
    <div id="heroCarousel" data-bs-interval="5000" class="carousel slide carousel-fade" data-bs-ride="carousel">
        <ol class="carousel-indicators" id="hero-carousel-indicators"></ol>
        <div class="carousel-inner" role="listbox">
            <?php
            //count
            $var1 = 'active';
            //recorrer
            foreach ($data['Sliders'] as $links) {
                //Solo si enlace existe
                if(isset($links['Tittle'])&&$links['Tittle']!=''){
                    echo '
                    <div class="carousel-item '.$var1.'" style="background-image: url('.$BASE.'/assets/img/slider/'.$links['Img'].')">
                        <div class="carousel-container">
                            <div class="container">
                                <h2 class="animate__animated animate__fadeInDown">'.$links['Tittle'].'</h2>
                                <p class="animate__animated animate__fadeInUp">'.norm_text($links['Text']).'</p>';
                                if(isset($links['Link'])&&$links['Link']!=''){  echo '<a href="'.$links['Link'].'" class="btn-get-started animate__animated animate__fadeInUp scrollto">'.norm_text($links['LinkText']).'</a>';}
                                echo '
                            </div>
                        </div>
                    </div>';
                    //se vacia
                    $var1 = '';
                }
            } ?>
        </div>
        <a class="carousel-control-prev" href="#heroCarousel" role="button" data-bs-slide="prev">
            <span class="carousel-control-prev-icon bi bi-chevron-left" aria-hidden="true"></span>
        </a>
        <a class="carousel-control-next" href="#heroCarousel" role="button" data-bs-slide="next">
            <span class="carousel-control-next-icon bi bi-chevron-right" aria-hidden="true"></span>
        </a>
    </div>
</section>