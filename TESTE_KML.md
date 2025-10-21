# Teste do Sistema de Upload KML

## 🔍 **Como Testar o Preview KML:**

### 1. **Preparação:**
- Certifique-se de estar logado no sistema
- Acesse um projeto existente
- Vá para a página do mapa

### 2. **Upload do KML:**
- Use o arquivo `teste.kml` criado na raiz do projeto
- Ou use o arquivo de exemplo em `storage/app/public/kml/exemplo.kml`
- Faça upload através do formulário na página do mapa

### 3. **Verificação do Fluxo:**

**Se o preview NÃO aparecer:**
1. Verifique os logs em `storage/logs/laravel.log`
2. Procure por mensagens como:
   - "KML Preview Data:"
   - "KML Processing Failed:"
   - "KML Upload Exception:"

**Se aparecer erro 500:**
- Verifique se todas as dependências estão instaladas
- Execute: `composer install`
- Verifique se o storage link está criado: `php artisan storage:link`

### 4. **Teste Manual:**

**Teste 1 - Upload Simples:**
```bash
# No terminal, dentro do projeto:
curl -X POST http://localhost:8001/projects/1/upload-kml \
  -H "Content-Type: multipart/form-data" \
  -F "kml_file=@teste.kml"
```

**Teste 2 - Verificar Sessão:**
```php
// No tinker:
php artisan tinker
>>> session('kml_preview_data')
```

### 5. **Possíveis Problemas:**

**Problema 1: Arquivo não é processado**
- Verificar se o arquivo KML tem formato válido
- Verificar se as coordenadas estão corretas
- Verificar se o namespace KML está correto

**Problema 2: Redirecionamento não funciona**
- Verificar se as rotas estão registradas
- Verificar se o middleware de auth está funcionando
- Verificar se há erros de autorização

**Problema 3: Dados não aparecem no preview**
- Verificar se os dados estão sendo salvos na sessão
- Verificar se a view está recebendo os dados corretos
- Verificar se há erros JavaScript no console

### 6. **Debug Steps:**

1. **Verificar Logs:**
   ```bash
   tail -f storage/logs/laravel.log
   ```

2. **Verificar Rotas:**
   ```bash
   php artisan route:list | grep kml
   ```

3. **Verificar Sessão:**
   - Abrir DevTools no navegador
   - Ir para Application > Storage > Session
   - Procurar por 'kml_preview_data'

4. **Verificar Console JavaScript:**
   - Abrir DevTools
   - Ir para Console
   - Verificar se há erros JavaScript

### 7. **Arquivo de Teste KML:**

O arquivo `teste.kml` contém:
- 1 lote com nome "Lote 001"
- Coordenadas válidas em São Paulo
- Dados estendidos (valor e parcelas)
- Formato KML válido

### 8. **Resultado Esperado:**

Após o upload, você deve:
1. Ser redirecionado para `/projects/1/kml-preview`
2. Ver uma página com:
   - Mapa centralizado no lote
   - Tabela com 1 lote listado
   - Botões "Confirmar e Salvar" e "Cancelar"

### 9. **Se Ainda Não Funcionar:**

Execute estes comandos para debug:
```bash
# Limpar cache
php artisan cache:clear
php artisan config:clear
php artisan route:clear

# Verificar permissões
chmod -R 755 storage/
chmod -R 755 bootstrap/cache/

# Verificar logs
tail -f storage/logs/laravel.log
```

### 10. **Informações para Debug:**

Se o problema persistir, forneça:
- Mensagem de erro exata
- Conteúdo do arquivo `storage/logs/laravel.log`
- Screenshot da página de erro
- URL que está sendo acessada


