# Rn order comment #

## Opis ##
Moduł odpowiada za ustawianie komentarza w zamówieniu po jego złożeniu. Treść komentarza jest pobierana z panelu administracyjnego.


### Funkcjonalności ###
* Po złożeniu zamówienia jego id trafia na kolejkę, skąd jest następnie pobierany.
Na jego podstawie ustawiany jest komentarz, którego treść pochodzi z konfiguracji.


### Konfiguracja ###
`Stores -> Configuration -> Sales -> Sales -> Order Comment`
* Komentarz - Pole do wpisania treści komentarza.


### Testowanie ###
Aby przetestować funkcjonalność, należy ustawić treść wiadomości oraz złożyć zamówienie.
W przypadku testowania na środowisku testowym należy poczekać na uruchomienie consumera.
Lokalnie należy użyć komendy `bin/magento queue:consumer:start rn.order.comment`.
