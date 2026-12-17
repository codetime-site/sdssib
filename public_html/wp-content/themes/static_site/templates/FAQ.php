<?php
$var = codetime_get_variables(['title', 'backgroud_clr']);
$theme = ($var['backgroud_clr'] == 'bg-dark') ? "bg-light" : "";
?>

<section class=" section faq-section <?= $var['backgroud_clr']; ?>">
	<div class="container" theme_dark="<?= esc_attr($theme);?>">
		<?php if ($var['title']): ?>
			<h2 class="maps__title">
				<?= esc_html($var['title']) ?>
			</h2>
		<?php endif; ?>

		<div class="accordion">
			<div class="accordion-item">
				<?php if (have_rows('questions_rep')): ?>
					<?php while (have_rows('questions_rep')): the_row();
						$sub_vars = codetime_get_variables(['question', 'answer']);
						?>
						<div class="accordion__block">
							<?php if ($sub_vars['question']): ?>
								<button id="accordion-button-1" class="accordion__question" aria-expanded="false"> <?= esc_html($sub_vars['question']) ?>
									<span class="accordion-title"></span>
									<span class="icon" aria-hidden="true"></span>
								</button>
							<?php endif; ?>

							<?php if ($sub_vars['answer']): ?>
								<div class="accordion__answer">
									<p><?= $sub_vars['answer'] ?></p>
								</div>
							<?php endif; ?>
						</div>



					<?php endwhile; ?>
				<?php endif; ?>
			</div>
		</div>
	</div>

</section>