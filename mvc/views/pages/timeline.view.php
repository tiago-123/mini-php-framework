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
				<div class="col publishBox">

					<?php $newPost = new Form() ?>
					<?php $newPost->start($this->formData, action: '/publish') ?>
					<?php $newPost->textarea(label: 'Share a new post', attribute: 'post') ?>
					<div class="col mt-2 d-flex justify-content-end">
						<button type="submit" class="btn btn-primary">Publish</button>
					</div>
					<?php $newPost->end() ?>

				</div>
			</div>

			<?php foreach ($this->postData['posts'] as $post): ?>
				<div class="row tweet">
					<div class="col">
						<p><strong><?= $post['name']; ?></strong> <span class="text text-muted"> - <small><?= $post['created_at']; ?></small></span></p>
						<p><?= $post['post']; ?></p>
						<br>
						<?php if ($post['user_id'] === $_SESSION['user_id']): ?>
							<form action="/deletePost" method="POST">
								<div class="col d-flex justify-content-end">
									<input type="hidden" name="remove" value="<?= $post['id'] ?>">
									<button type="submit" class="btn btn-danger"><small>Remover</small></button>
								</div>
							</form>
						<?php endif ?>
					</div>
				</div>
			<?php endforeach ?>

			<nav class="mt-4 mb-5">

				<?php
				$pages = ceil($this->postData['total_posts_count'] / $this->postData['pagination']);
				$previousPage = ($this->postData['current_page'] - 1) === 0 ? 1 : ($this->postData['current_page'] - 1);
				$nextPage = ($this->postData['current_page'] + 1) >= $pages ? $pages : ($this->postData['current_page'] + 1);				
				?>
				
				<ul class="pagination justify-content-center">
					<li class="page-item"><a class="page-link" href="?page=<?php echo $previousPage ?>">Previous</a></li>
					<?php for ($i = 1; $i <= $pages; $i++): ?>
						<li class="page-item"><a class="page-link <?php echo $i === $this->postData['current_page'] ? 'active' : ''?>" href="?page=<?php echo $i ?>"><?php echo $i ?></a></li>
					<?php endfor ?>
					<li class="page-item"><a class="page-link" href="?page=<?php echo $nextPage ?>">Next</a></li>
				</ul>
			</nav>

		</div>


		<div class="col-md-3">
			<div class="quemSeguir">
				<span class="quemSeguirTitulo">Quem seguir</span><br />
				<hr />
				<a href="/search" class="quemSeguirTxt">Procurar por pessoas conhecidas</a>
			</div>
		</div>

	</div>
</div>