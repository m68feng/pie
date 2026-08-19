<!DOCTYPE html>

<html>

<head>
     <link rel="stylesheet" href="../style/mystyle.css">
     <title>Contact Us</title>
     <style>
      .error{
         color: red;
         font-size: 14px;
      }
     </style>
</head>

<body>

   <?php include('../includes/header.php'); ?>
   <?php include('../includes/navigation.php'); ?>

   <div id="contentWrapper" class="content">

   <h1>Contact Us</h1>
   <form id="contactForm" action="post-message.php" method="post"> 
      <label for="Sal">Salutation: </label>
      <select id="Sal" name="salutation" required>
      <option disabled selected value> --Select a Salutation-- </option>
      <option value="mr">Mr</option>
      <option value="ms">Ms</option>
      <option value="mrs">Mrs</option>
      <option value="mdm">Mdm</option>
      </select>
      <div id="salutationError" class="error"></div>
      <br>

      Name: <input type="text" id="nam" name="name" required>
      <div id="nameError" class="error"></div>
      <br>
      E-mail: <input type="text" id="email" name="email" required>
      <div id="emailError" class="error"></div>
      <br>
      Phone Number: <input type="tel" id="phone" name="phone" required>
      <div id="phoneError" class="error"></div>
      <br>

      Type of Enquiry:
      <input type="checkbox" name="enquiry" value="General Enquiry"> General Enquiry
      <input type="checkbox" name="enquiry" value="Complaints"> Complaints
      <input type="checkbox" name="enquiry" value="Suggestions"> Suggestions 
      <div id="enquiryError" class="error"></div>
      <br>

      Subject:<br>
      <textarea id="message" name="message" rows="10" cols="30" required></textarea>
      <div id="messageError" class="error"></div>
      <br>

      <input type="button" value="Send" onclick="validateForm()">
   </form> 
</div>

   <?php include('../includes/footer.php'); ?>

   <script>
      function validateForm(){
         var isValid = true;
         var form = document.getElementById('contactForm');

         //clear previous error message
         document.querySelectorAll('#contactForm div').forEach(function(div){
            div.textContent = '';
         });

         //validate salutation
         if(form['salutation'].value.trim()=== ''){
            document.getElementById('salutationError').textContent = 'Please select your salutation';
            isValid = false;
         }

         //validate name
         if(form['name'].value.trim()=== ''){
            document.getElementById('nameError').textContent = 'Name is required';
            isValid = false;
         }

         //validate email using regex
         let emailPattern = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/; 

         if(form['email'].value.trim()=== ''){
           document.getElementById('emailError').textContent = 'Email is required';
           isValid = false;
         }else if (!emailPattern.test(form['email'].value)){
            document.getElementById('emailError').textContent = 'Email is not valid';
            isValid = false;
         }

         //validate phone num
         if(form['phone'].value.trim()=== ''){
           document.getElementById('phoneError').textContent = 'Phone number is required';
           isValid = false;
         }else if (!/^\d{10,15}$/.test(form['phone'].value)){
            document.getElementById('phoneError').textContent = 'Enter a valid phone number';
            isValid = false;
         }

         //validate enquiry type, convert the checkbox collection into an array
          if(![...form['enquiry']].some(checkbox => checkbox.checked)){
           document.getElementById('enquiryError').textContent = 'Please select at least one type of enquiry';
           isValid = false;
         }

          //validate message
         if(form['message'].value.trim() === ''){
           document.getElementById('messageError').textContent = 'Message is required';
           isValid = false;
         }

         if(isValid==true){
            form.submit();
         }
      }
   </script>
</body>

</html>