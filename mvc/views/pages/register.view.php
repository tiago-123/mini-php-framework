<?php

declare(strict_types=1);

use models\Form;

?>


<div class="container">
    <div class="d-flex justify-content-center mt-5">
        <div class="card" style="width: 36rem;">
            <div class="card-body">

                <div class="d-flex justify-content-center">
                    <img src="/img/twitter_logo.png" />
                </div>

                <div class="row">
                    <div class="col">
                        <h2>Create your account</h2>
                    </div>
                </div>

                <div class="row">
                    <div class="col">

                        <?php $form = new Form(); ?>
                        <?php $form->start($this->userData); ?>
                        <?php $form->field(label:'Name', type:'text', attribute:'name'); ?>
                        <?php $form->field(label:'E-mail', type:'email', attribute:'email'); ?>
                        <?php $form->field(label:'Password', type:'password', attribute:'password'); ?>
                        <?php $form->field(label:'Confirm password', type:'password', attribute:'confirmPassword'); ?>
                        <div class="form-text mt-4 mb-4">
                            Ao inscrever-se, você concorda com os Termos de Serviço e com as Políticas de Privacidade, incluindo o Uso de Cookies. Outras pessoas poderão encontrar você pelo e-mail ou número de telefone fornecido · Opções de Privacidade
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Inscrever-se</button>
                        <?php $form->end(); ?>

                    </div>
                </div>

            </div>
        </div>
    </div>
</div>