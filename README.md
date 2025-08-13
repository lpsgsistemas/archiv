# Primeira execução

```php
/*
*            (__)
*            (oo)
*     /-------\/
*    / |     ||
*   *  ||----||
*      ^^    ^^
*     Vaca Esperta
*/

```

```php
ADMIN_SETUP_BLOG=true
```

## seeds do admin

````php
php artisan vendor:publish --tag=admin-db --force
````

## tradução pt-br

````php
php artisan vendor:publish --tag=admin-lang --force
````

## assets do admin

````php
php artisan vendor:publish --tag=admin-assets --force
````

## views do admin. Só execute se for necessário customizar layout do admin

````php
php artisan vendor:publish --tag=admin-views --force
````

````php
php artisan migrate --seed
````

## Shell disponivel

````php
php artisan cow:admin {email} --create  //Make sure there is a user with the admin role that has all of the necessary permissions.

php artisan cow:storage-clear           //Limpa arquivos temporarios livewire e tmp uploads gallery

php artisan cow:blog                    //Gera estrutura de blog

php artisan cow:clear-livewire-tmp      //Limpa a pasta livewire-tmp arquivos com mais de 1 hora

php artisan cow:clear-tmp               //Limpa a pasta storage/app/public/tmp arquivos com mais de 1 hora

php artisan cow:copy-livewire-stubs     //Copiar stubs do livewire para layout padrão cow

php artisan cow:developer               //Sincronizar todas as permissões com usuários de desenvolvimento.

php artisan cow:flush-sessions          //Flush all user sessions

php artisan cow:gd_info                 //Exibir versão e suporte a lib php-GD.

php artisan cow:gitignore               //Remove specific lines from .gitignore and database/.gitignore

php artisan cow:legacy:developer        //Sincronizar todas as permissões com usuários de desenvolvimento, no padrão antigo.

php artisan cow:make:admin              //CRUD Administrativo: Models, Admin/Component/{name}/Form e Admin/Component/{name}/Index.

php artisan cow:make:livewire:site      //Component Site: Site/Component/{name}

php artisan cow:make:site               //CRUD Site: /Http/Controllers/Site/{name}Controller.php, views/site/{name}/view.blade.php e views/site/{name}/show.blade.php.

php artisan cow:varnish-flush          //ex: --path="/category" or --path:"/category/post-slug". Default path is "/"
````

## Configurar blog

## Lista de Helpers

```php
// o mais importante é o primeiro argumento podendo passar assim  asset_gallery('arquivo.jpg'), vale lembrar que essa função pode ser mais inteligente, exemplo vc pode salvar no banco o caminho da imagem e informar o disk onde ela se encontra por exemplo s3.

asset_gallery('arquivo.jpg', 'nao_tem_foto.jpg', 'public');

// Bom e velho cortador de texto para um limite padrão de 10 caracteres
cutText($result->description, 50);

//função para ajudar a calcular a porcentagem ex: 15% de 150 vc pode executar com a porcentagem negativa também 
calcPercent(150, 15);

calcPercent(150, -15);

//velha função para mascarar e-mail 
maskMail($result->email) // rod***o@tnb.s**d*io

//funçao para calcular tempo de leitura 
getReadTime($result->description) // return 4


//extrair a idade 
age('05/01/1990') // 34

age('1990-01-05', 'us') // 34

//formatar cpf ou cnpj

formatCnpjCpf(98984535087) // 989.845.350-87
formatCnpjCpf(15171360000123) // 15.171.360/0001-23

//Helpers de data para substituir \Utils::$week, \Utils::$month, \Utils::$month_short, \Utils::$monthNumToExt, \Utils::$monthNumToAbrv e \Utils::$day_of_week 

getMonth(now()) // return 'Janeiro'
getAbbrMonth(now()) // return 'Jan'

getMonth($result->created_at) // return 'Janeiro'
getAbbrMonth($result->created_at) // return 'Jan'

getYear(now()) // return '2024'
getAbbrYear(now()) // return '24'

getYear($result->created_at) // return '2024'
getAbbrYear($result->created_at) // return '24'

getYear($result->created_at) // return '2024'
getAbbrYear($result->created_at) // return '24'

getWeekDay(now()) // return 'Quarta-feira'
getAbbrWeekDay(now()) // return 'Qua'

getWeekDay($result->created_at) // return 'Quarta-feira'
getAbbrWeekDay($result->created_at) // return 'Qua'

getDateHumanized(now()) // return "31 janeiro, 2024"
getDateHumanized($result->created_at) // return "31 janeiro, 2024"

getDateTimeHumanized(now())  // return "31 janeiro, 2024 14:36:18"
getDateTimeHumanized($result->created_at) // return "31 janeiro, 2024 14:36:18"


// outras funções nativas do admin-setup

@permission('admin.posts.index') //return true ou false

@developer //return true ou false
    //mostrar botão administrativo
@enddeveloper

@datetime((new Date('1990-01-05 15:00:00'))) //return 05/01/1990 15:00:00

@money(150.00) // R$ 150,00
@money(1500.00) // R$ 1.500,00

// Precisa cadastrar em variável de ambiente
@gtmScript // exibe o bloco de script GTM
@gtmFrame // Exibe iframe GTM

```
