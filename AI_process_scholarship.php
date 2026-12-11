<!-- Form Handler to go with the scholarhsip.html page  -->

<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Form Submitted!</title>
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
	<style>
		:root {
			--bg-page: #09090B;
			--bg-card: #121216;
			--bg-accent-soft: rgba(185, 28, 28, 0.14);
			--text-primary: #F2EFE9;
			--text-secondary: #9C968E;
			--border-subtle: #27252B;
			--accent: #B91C1C;
			--accent-bright: #DC2626;
		}

		* {
			box-sizing: border-box;
			margin: 0;
			padding: 0;
		}

		body {
			background-color: var(--bg-page);
			background-image: radial-gradient(circle at top center, #1F1114 0%, #09090B 65%);
			color: var(--text-primary);
			font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
			min-height: 100vh;
			display: flex;
			align-items: center;
			justify-content: center;
			padding: 2rem 1.25rem;
			-webkit-font-smoothing: antialiased;
		}

		.card {
			background-color: var(--bg-card);
			border: 1px solid var(--border-subtle);
			border-top: 3px solid var(--accent);
			border-radius: 4px;
			box-shadow: 0 28px 60px -15px rgba(0, 0, 0, 0.85), 0 0 40px -15px rgba(185, 28, 28, 0.25);
			max-width: 460px;
			width: 100%;
			padding: 3.25rem 2.75rem;
			text-align: center;
		}

		.status-emblem {
			width: 52px;
			height: 52px;
			margin: 0 auto 1.65rem;
			background-color: var(--bg-accent-soft);
			border: 1px solid var(--accent);
			color: var(--accent-bright);
			display: flex;
			align-items: center;
			justify-content: center;
			transform: rotate(45deg);
		}

		.status-emblem svg {
			transform: rotate(-45deg);
		}

		h3.title {
			font-family: 'Cinzel', Georgia, serif;
			font-size: 1.85rem;
			font-weight: 700;
			letter-spacing: 0.04em;
			line-height: 1.2;
			color: var(--text-primary);
			margin-bottom: 1.15rem;
		}

		.divider {
			width: 56px;
			height: 1px;
			background: linear-gradient(90deg, transparent, var(--accent-bright), transparent);
			margin: 0 auto 1.35rem;
		}

		.confirmation-message {
			font-family: 'Inter', sans-serif;
			font-size: 0.95rem;
			font-weight: 400;
			line-height: 1.65;
			color: var(--text-secondary);
		}

		.confirmation-message strong {
			color: var(--text-primary);
			font-weight: 600;
		}

		.back-link {
			display: inline-block;
			margin-top: 2.25rem;
			font-size: 0.78rem;
			font-weight: 600;
			letter-spacing: 0.14em;
			text-transform: uppercase;
			color: var(--accent-bright);
			text-decoration: none;
			border-bottom: 1px solid transparent;
			padding-bottom: 3px;
			transition: color 0.2s ease, border-color 0.2s ease;
		}

		.back-link:hover {
			color: var(--text-primary);
			border-bottom-color: var(--accent-bright);
		}

		@media (max-width: 480px) {
			.card {
				padding: 2.5rem 1.5rem;
			}
			h3.title {
				font-size: 1.6rem;
			}
		}
	</style>
</head>
<body>
	<main class="card">
		<div class="status-emblem" aria-hidden="true">
			<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="square" stroke-linejoin="miter">
				<polyline points="20 6 9 17 4 12"></polyline>
			</svg>
		</div>

		<h3 class="title">Form Submitted Successfully!</h3>
		<div class="divider"></div>

		<?php 
			//Variables that will extract data from the form array
			$firstName = $_POST['fName'];
			$lastName = $_POST['lName'];
			$email = $_POST['user_email'];
		
			//Output the form data to the web page
			echo "<h3 class='confirmation-message'>Thank you, <strong>$firstName</strong>. A confirmation email has been sent to: <strong>$email</strong></h3>";
		?>

		<a href="scholarship_AI.html" class="back-link">&larr; Return to application</a>
	</main>
</body>
</html>