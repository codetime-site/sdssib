<?php
$var = codetime_get_variables(['title', 'backgroud_clr']);
?>

<section class="faq-section <?= $var['backgroud_clr']; ?>">
	<div class="container">

		<?php if ($var['title']): ?>
			<h2 class="faq-title"> <?= esc_html($var['title']) ?> </h2>
		<?php endif; ?>

		<div class="faq-list">

			<?php if (have_rows('questions_rep')): ?>
				<?php while (have_rows('questions_rep')):the_row();
					$sub_vars = codetime_get_variables(['question', 'answer']);
					?>
					<div class="faq-item active">
						<?php if ($sub_vars['question']): ?>
							<button class="faq-question" type="button">
								<span><?= esc_html($sub_vars['question']) ?></span>
								<svg class="faq-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
									stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
									<polyline points="6 9 12 15 18 9"></polyline>
								</svg>
							</button>
						<?php endif; ?>
						<?php if ($sub_vars['answer']): ?>
							<div class="faq-answer">
								<p><?= $sub_vars['answer']?></p>
							</div>
						<?php endif; ?>
					</div>
				<?php endwhile; ?>
			<?php endif; ?>

		</div>

	</div>
</section>