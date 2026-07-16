<section id="cta" class="cta">
    <div class="container" data-aos="zoom-in">
        <div class="text-center">
            <?php if(isset($data['CTA'][1]['Titulo'])&&$data['CTA'][1]['Titulo']!=''){ ?>       <h3><?php echo norm_text($data['CTA'][1]['Titulo']); ?></h3><?php } ?>
            <?php if(isset($data['CTA'][1]['Subtitulo'])&&$data['CTA'][1]['Subtitulo']!=''){ ?> <p><?php echo norm_text($data['CTA'][1]['Subtitulo']); ?></p><?php } ?>
            <?php if(isset($data['CTA'][1]['Link'])&&$data['CTA'][1]['Link']!=''){ ?>           <a class="cta-btn" href="<?php echo $data['CTA'][1]['Link']; ?>"><?php echo $data['CTA'][1]['LinkText']; ?></a><?php } ?>
        </div>
    </div>
</section>