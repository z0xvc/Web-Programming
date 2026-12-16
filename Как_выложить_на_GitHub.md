# Как выложить РГР на свой GitHub

1. Войти в свой аккаунт на https://github.com и открыть https://github.com/new.
2. Назвать репозиторий Web-Programming. Выбрать Public, чтобы преподаватель мог открыть ссылку. Не добавлять README, .gitignore и лицензию: локальный проект уже содержит README и историю.
3. Нажать Create repository. Скопировать HTTPS-адрес своего нового репозитория.
4. Открыть PowerShell в папке сдачи и выполнить следующие команды по одной. Вместо YOUR_LOGIN подставить свой логин:

```powershell
git remote add origin https://github.com/YOUR_LOGIN/Web-Programming.git
git push -u origin main
```

Локальный репозиторий уже подготовлен: init/add/commit повторять не нужно. Если Git откроет окно авторизации GitHub, войти в свой аккаунт самостоятельно; пароль не надо отправлять в чат.

5. Обновить страницу репозитория и проверить, что появились labs, reports, rgr-variant-04, README.md и variant-04.zip. Ссылка для преподавателя будет https://github.com/YOUR_LOGIN/Web-Programming. РГР открывается в папке rgr-variant-04.

Команды выполняются из папки:

C:\Users\ebalo\OneDrive\Рабочий стол\Codex\Веб_Буц_10-14_РГР4

Архив содержит рабочие файлы без .git; после распаковки архива на другой компьютер перед командами выше выполнить `git init -b main`, `git add .`, `git commit -m "Добавить лабораторные 10-14 и РГР вариант 4"`, предварительно задав user.name и свой учебный email.

Альтернатива через браузер: в новом репозитории выбрать Add file → Upload files, перетащить содержимое папки сдачи, затем Commit changes. GitHub принимает до 100 файлов за раз и до 25 MiB на файл, поэтому загрузку может потребоваться разделить на несколько частей. Загружать нужно файлы и папки, а не только общий ZIP: так структура будет видна как в образце.

Документация: https://docs.github.com/en/repositories/creating-and-managing-repositories/quickstart-for-repositories и https://docs.github.com/en/repositories/working-with-files/managing-files/adding-a-file-to-a-repository
