Get-ChildItem 'database/migrations/*.php' | ForEach-Object {
    $file = $_.FullName
    $content = Get-Content $file
    $newContent = $content[0], $content[1], 'use Illuminate\Database\Migrations\Migration;', 'use Illuminate\Database\Schema\Blueprint;', 'use Illuminate\Support\Facades\Schema;' + $content[2..($content.Length-1)]
    Set-Content $file $newContent
}
