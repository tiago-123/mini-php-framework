<?php

declare(strict_types=1);

use models\Form;

?>


<nav class="navbar navbar-expand-lg menu">
	<div class="container">
		<div class="navbar-nav">
			<a class="menuItem" href="/timeline">
				Home
			</a>

			<a class="menuItem" href="/logout">
				Sair
			</a>
			<img src="/img/twitter_logo.png" class="menuIco" />
		</div>
	</div>
</nav>

<div class="container mt-5">
	<div class="row pt-2">

		<div class="col-md-3">

			<div class="perfil">
				<div class="perfilTopo">

				</div>

				<div class="perfilPainel">

					<div class="row mt-2 mb-2">
						<div class="col mb-2">
							<span class="perfilPainelNome"><?= $this->userData->{0}->name ?></span>
						</div>
					</div>

					<div class="row mb-2">

						<div class="col">
							<span class="perfilPainelItem">Tweets</span><br />
							<span class="perfilPainelItemValor"><?= $this->userData->{1}->total_posts_published ?></span>
						</div>

						<div class="col">
							<span class="perfilPainelItem">Seguidores</span><br />
							<span class="perfilPainelItemValor"><?= $this->userData->{2}->total_followers ?></span>
						</div>

						<div class="col">
							<span class="perfilPainelItem">Seguindo</span><br />
							<span class="perfilPainelItemValor"><?= $this->userData->{3}->total_followings ?></span>
						</div>

					</div>

				</div>
			</div>

		</div>

		<div class="col-md-6">

			<div class="row mb-2">
				<div class="col">
					<div class="card">
						<div class="card-body">

							<?php $form = new Form(); ?>
							<?php $form->start($this->formData); ?>
							<div class="input-group">
								<?php $form->field(label: 'Who are you looking for?', type: 'text', attribute: 'searchTerm'); ?>
								<button class="btn btn-primary" type="submit">Procurar</button>
							</div>
							<?php $form->end(); ?>

						</div>
					</div>
				</div>
			</div>

			<div class="row mb-2">
				<div class="col">

					<?php if ($this->searchResult) : ?>
						<?php foreach ($this->searchResult as $result) : ?>
							<?php $username = $result->name ?>
							<?php $userID = $result->id ?>
							<?php $isFollowing = $result->is_following ?>

							<div class="card">
								<div class="card-body">
									<div class="row">
										<div class="col-md-6">
											<?= $username ?>
											<?php var_dump($result) ?>
										</div>

										<div class="col-md-6 d-flex justify-content-end">
											<div>
												<?php if (!$isFollowing) : ?>
													<a href="/action?action=follow&user_id=<?= $userID ?>" class="btn btn-success">Seguir</a>
												<?php else : ?>
													<a href="/action?action=unfollow&user_id=<?= $userID ?>" class="btn btn-danger">Deixar de seguir</a>
												<?php endif ?>
											</div>
										</div>
									</div>
								</div>
							</div>

						<?php endforeach ?>
					<?php endif ?>

				</div>
			</div>

		</div>
	</div>
</div>