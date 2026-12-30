// The page only talks to OUR backend (api/...). The backend talks to the public API.
function searchBooks() {
  $('#result').text('Loading…');
  $.ajax({ url: 'api/books.php', data: { q: $('#query').val() }, dataType: 'json' })
    .done(function (data) {
      if (data.books.length === 0) {
        $('#result').text('No books found.');
        return;
      }
      const list = $('<ul class="list-group list-group-flush">');
      data.books.forEach(function (b) {
        list.append(
          $('<li class="list-group-item px-0">').append(
            $('<strong>').text(b.title),
            $('<div class="small text-muted">').text(b.author + (b.year ? ' · ' + b.year : ''))
          )
        );
      });
      $('#result').empty().append(list);
    })
    .fail(function (xhr) {
      const msg = xhr.responseJSON ? xhr.responseJSON.error : 'The server did not answer.';
      $('#result').empty().append($('<p class="text-danger mb-0">').text(msg));
    });
}

$(function () {
  $('#load').on('click', searchBooks);
  $('#query').on('keydown', function (e) { if (e.key === 'Enter') searchBooks(); });
  $.getJSON('api/health.php', function (h) { $('#version').text(h.commit); });
  searchBooks();
});
