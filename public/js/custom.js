
    // Bootstrap 5 event listener
var ticketModal = document.getElementById('ticketModal')
ticketModal.addEventListener('show.bs.modal', function (event) {
  var button = event.relatedTarget // button that triggered the modal
  var eventId = button.getAttribute('data-event-id')
  var eventTitle = button.getAttribute('data-event-title')

  // Set hidden input
  var modalInput = ticketModal.querySelector('#modal_event_id')
  modalInput.value = eventId

  // Set modal title (optional)
  ticketModal.querySelector('.modal-title').textContent = 'Register for ' + eventTitle
})

