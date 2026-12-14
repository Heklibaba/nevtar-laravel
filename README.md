# Nevtar

Ez egy Laraveles beadando. A Magyarnevek.hu API-t hasznaltam hozza.

Az oldalon lehet neveket listazni es nev szerint keresni. Ha rakattintasz egy nevre, latszik a leirasa, a nevnapja es hogy evente hanyan kaptak azt a nevet.

## Inditas

1. A projekt mappajaban futtasd a `composer install` parancsot.
2. Masold le az `.env.example` fajlt `.env` neven.
3. Az `.env` fajlban a `MAGYARNEVEK_API_KEY=` sorba ird be a kapott API kulcsot.
4. XAMPP alatt futtasd ezeket:

```cmd
C:\xampp\php\php.exe artisan key:generate
C:\xampp\php\php.exe artisan serve
```

5. [Itt tudod megnyitni az oldalt](http://127.0.0.1:8000).
