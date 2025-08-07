const Payment = {

  publicAPIKey: "key_dqdReATCtLeCnMXdU8WrqwA",
  APILanguage: "es",

  tokenParams: {
    available: false,
    card: {
      number: "",
      name: "",
      exp_year: "",
      exp_month: "",
      cvc: ""
    }
  },

  setParameters: function (data) {
    this.tokenParams.available = true;
    this.tokenParams.card.number = data.numero_tarjeta;
    this.tokenParams.card.name = data.nombre;
    this.tokenParams.card.exp_year = data.ano_vencimiento;
    this.tokenParams.card.exp_month = data.mes_vencimiento;
    this.tokenParams.card.cvc = data.codigo;
  },

  // Tokenizacion de la tarjeta para seguridad
  tryToPay: function (successResponseHandler, errorResponseHandler) {
    if (this.tokenParams.available) {
      Conekta.setPublishableKey(this.publicAPIKey);
      Conekta.setLanguage(this.APILanguage);
      Conekta.token.create(this.tokenParams, successResponseHandler, errorResponseHandler);
    }
    else {
      console.log("ERROR: No has inicializado los valores de la tarjeta");
    }
  }
}

module.exports = Payment;


// // ------------------------------------------------------------------
// // Validacion de Informacion
// // ------------------------------------------------------------------
// //  revisa que el formato del número de la tarjeta.
// Conekta.card.validateNumber('4242424242424242');          //true
// Conekta.card.validateNumber('4242-42424242-4242');        //true
// Conekta.card.validateNumber('4242 4242 4242 4242');       //true
// Conekta.card.validateNumber('4242-1111-1111-1111');       //true
// Conekta.card.validateNumber('12345678');                  //false
// Conekta.card.validateNumber('mistake');                   //false
//
// // revisa si la fecha de expiración es una fecha válida y futura.
// Conekta.card.validateExpirationDate('02', '2020');        //true
// Conekta.card.validateExpirationDate(2, 2020);             //true
// Conekta.card.validateExpirationDate('02', '10');          //false
// Conekta.card.validateExpirationDate('02', '14');          //false
//
// // revisa si el código de seguridad es un entero válido (de 3 a 4 caracteres).
// Conekta.card.validateCVC('123');                          //true
// Conekta.card.validateCVC(123);                            //true
// Conekta.card.validateCVC(1234);                           //true
// Conekta.card.validateCVC('');                             //false
// Conekta.card.validateCVC('abc');                          //false
// Conekta.card.validateCVC(99999999);                       //false
//
// // regresa el tipo de tarjeta como un string.
// Conekta.card.getBrand('4242-4242-4242-4242');             //visa
// Conekta.card.getBrand('378282246310005');                 //amex
// Conekta.card.getBrand('5555555555554444');                //mastercard
// Conekta.card.getBrand('1234');
// ------------------------------------------------------------------
