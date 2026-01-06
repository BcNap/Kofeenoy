<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">    
  <link rel="shortcut icon" type="image/x-icon"href="img/logo.png">
<link rel="icon" href="img/logo.png">

<link href="css/faq.css" rel="stylesheet">
<link href="css/style.css" rel="stylesheet">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Coffee FAQ</title>
</head>
<body>
  <?php
include 'header.php';
?>
  <div class="backgroundd"></div>
  <div class="faqcontainer">
    <h1>Coffee FAQ</h1>
    <div class="faq">
      <div class="faq-question">What is coffee?</div>
      <div class="faq-answer">Coffee is a brewed drink made from roasted coffee beans, which are the seeds of the Coffea plant. It is a popular beverage consumed worldwide.</div>

      <div class="faq-question">What are the different types of coffee?</div>
      <div class="faq-answer">There are various types of coffee, including espresso, cappuccino, latte, Americano, and many more. Each type has its own unique flavor and preparation method.</div>

      <div class="faq-question">How much caffeine does coffee contain?</div>
      <div class="faq-answer">The caffeine content in coffee can vary depending on factors such as the type of coffee bean and the brewing method. On average, a standard cup of coffee contains about 95 mg of caffeine.</div>

      <div class="faq-question">How should I store coffee beans?</div>
      <div class="faq-answer">To keep your coffee beans fresh, store them in an airtight container in a cool, dark place. Avoid exposing them to direct sunlight or moisture.</div>

      <div class="faq-question">Can I submit my own coffee recipe to be featured on your website?</div>
      <div class="faq-answer">We appreciate your interest in contributing! We often welcome submissions from coffee enthusiasts. Please visit our "Contact" or "Join Now" page to find more information on how to submit your coffee recipe for consideration.</div>

      <div class="faq-question">Are the coffee recipes accompanied by step-by-step instructions or video tutorials?</div>
      <div class="faq-answer">Yes, our coffee recipes typically include detailed step-by-step instructions to guide you through the preparation process. In addition, we may provide video tutorials for some recipes to demonstrate techniques and enhance your understanding.</div>

      <div class="faq-question">Can I adjust the serving sizes of the coffee recipes to fit my needs?</div>
      <div class="faq-answer">Certainly! Many of our coffee recipes provide serving size options or instructions on how to adjust the measurements to make larger or smaller batches. This flexibility allows you to customize the recipe based on your desired portion.</div>

      <div class="faq-question">Can I share the coffee recipes on social media or with friends?</div>
      <div class="faq-answer">Absolutely! We encourage you to share our coffee recipes with others. Each recipe usually includes social media sharing buttons that allow you to easily share the recipe on platforms like Facebook, Twitter, or Instagram. You can also copy the recipe URL and share it directly with your friends or through messaging apps.</div>
    </div>

</div>
<script>

  const faqQuestions = document.querySelectorAll('.faq-question');

  faqQuestions.forEach(question => {
    question.addEventListener('click', () => {
      question.classList.toggle('active');
      const answer = question.nextElementSibling;

      // Toggle the active class on the parent element of the answer
      answer.classList.toggle('active');

      // Calculate the height of the answer dynamically
      const maxHeight = answer.classList.contains('active') ? answer.scrollHeight + 'px' : '0';

      // Apply the calculated height as inline style for animation
      answer.style.maxHeight = maxHeight;
    });
  });</script>
      <?php
      include 'footer.php';
      ?>
</body>
</html>