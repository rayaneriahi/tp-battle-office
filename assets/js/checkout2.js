const radioButtons = document.querySelectorAll('input[type="radio"][name="purchase[product]');
const paymentForm = document.querySelector("#payment-form")
const paymentStatus = document.querySelector("#payment-status");
const stripe = Stripe('pk_test_51Qd7rnH1YKkW1vzaISCbWPspRByGfqLVVmqXw4cDqhIjibEn9lL2s3hqYl7coLVmtAa92g6rGgg0eehrCBXk4mSD00u3kxfaOH'); // Remplace avec ta clé publique
const deliveryAddress = document.querySelector("#delivery-address");
const deliveryAddressElements = deliveryAddress.querySelectorAll(".delivery-address");
let elements;
let item = {};

radioButtons.forEach(radio => {
   radio.addEventListener("change", () => {
      item = {
         id: radio.value,
         amount: parseInt(radio.dataset.price)
      };
      initialize();
   });
   
});

M.Collapsible.init(deliveryAddress);

deliveryAddress.querySelectorAll('.collapsible-header').forEach((header) => {

   header.addEventListener('click', () => {

      const parentLi = header.parentElement;
      const isExpanded = !(parentLi.classList.contains('active'));

      if (isExpanded) {
         deliveryAddressElements.forEach((elements) => {
            elements.required = true;
         });
      }

      else {
         deliveryAddressElements.forEach((elements) => {
            elements.required = false;
         });
      }
   });
});

async function initialize() {

   const response = await fetch("payment/create", {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify({ item }),
   }).then((r) => r.json());

   const client_secret = response.client_secret;
   elements = stripe.elements({ clientSecret: client_secret });

   const paymentElement = elements.create('payment');
   paymentElement.mount('#payment-element');
}

paymentForm.addEventListener("submit", handleSubmit);
  
async function handleSubmit(e) {
   e.preventDefault();

   const response = await stripe.confirmPayment({
      elements,
      confirmParams: {
         return_url: "",
      },
      redirect: 'if_required'
   });

   if (response.paymentIntent.status === 'succeeded') {
      paymentStatus.value = 'PAID';
      paymentForm.submit();
   }
}