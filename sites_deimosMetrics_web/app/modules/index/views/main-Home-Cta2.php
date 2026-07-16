<section id="cta" class="cta">
    <div class="container" data-aos="zoom-in">
        <div class="text-center">
            <?php if(isset($data['CTA'][2]['Titulo'])&&$data['CTA'][2]['Titulo']!=''){ ?>       <h3><?php echo norm_text($data['CTA'][2]['Titulo']); ?></h3><?php } ?>
            <?php if(isset($data['CTA'][2]['Subtitulo'])&&$data['CTA'][2]['Subtitulo']!=''){ ?> <p><?php echo norm_text($data['CTA'][2]['Subtitulo']); ?></p><?php } ?>
            <?php if(isset($data['CTA'][2]['Link'])&&$data['CTA'][2]['Link']!=''){ ?>           <a class="cta-btn" href="<?php echo $data['CTA'][2]['Link']; ?>"><?php echo $data['CTA'][2]['LinkText']; ?></a><?php } ?>
        </div>
    </div>
</section>