# Guia de Upload de Arquivos KML

## 📁 **Como Funciona o Sistema de KML**

O sistema permite fazer upload de arquivos KML (Keyhole Markup Language) para importar automaticamente lotes com suas coordenadas geográficas.

### 🎯 **Funcionalidades Implementadas:**

1. **Upload de Arquivo KML**
   - Suporte a arquivos .kml
   - Tamanho máximo: 10MB
   - Validação de formato

2. **Processamento Automático**
   - Parse do XML KML
   - Extração de coordenadas de polígonos
   - Cálculo automático de área
   - Criação de lotes no banco de dados

3. **Armazenamento**
   - Arquivos salvos em `storage/app/public/kml/`
   - Link simbólico criado para acesso público
   - Referência salva no projeto

### 📋 **Estrutura KML Suportada:**

```xml
<?xml version="1.0" encoding="UTF-8"?>
<kml xmlns="http://www.opengis.net/kml/2.2">
  <Document>
    <Placemark>
      <name>Lote 001</name>
      <description>Descrição do lote</description>
      <ExtendedData>
        <Data name="valor">
          <value>150000.00</value>
        </Data>
        <Data name="parcelas">
          <value>60</value>
        </Data>
      </ExtendedData>
      <Polygon>
        <outerBoundaryIs>
          <LinearRing>
            <coordinates>
              -46.6333,-23.5505,0
              -46.6323,-23.5505,0
              -46.6323,-23.5495,0
              -46.6333,-23.5495,0
              -46.6333,-23.5505,0
            </coordinates>
          </LinearRing>
        </outerBoundaryIs>
      </Polygon>
    </Placemark>
  </Document>
</kml>
```

### 🔧 **Como Usar:**

1. **Acesse um projeto** na listagem
2. **Clique em "Mapa"** para ver a visualização
3. **Role até a seção "Upload de Arquivo KML"**
4. **Selecione um arquivo .kml** do seu computador
5. **Clique em "Upload KML"**
6. **Aguarde o processamento** e veja os lotes criados

### 📊 **Dados Extraídos Automaticamente:**

- **Nome do Lote**: Extraído do campo `<name>`
- **Descrição**: Extraído do campo `<description>`
- **Coordenadas**: Extraídas do `<Polygon>` ou `<Point>`
- **Área**: Calculada automaticamente usando fórmula de Shoelace
- **Valor**: Extraído do `<ExtendedData>` ou calculado (área × R$ 200)
- **Parcelas**: Extraído do `<ExtendedData>` ou padrão (60)

### 🎨 **Visualização no Mapa:**

- **Polígonos coloridos** para lotes com coordenadas KML
- **Cores dinâmicas** baseadas no status
- **Popups informativos** com dados dos lotes
- **Zoom automático** para mostrar todos os lotes

### ⚠️ **Limitações Atuais:**

- Suporte apenas a polígonos simples
- Não suporta múltiplos anéis (buracos)
- Cálculo de área é aproximado
- Coordenadas devem estar em WGS84 (lat/lng)

### 🚀 **Exemplo de Arquivo KML:**

Um arquivo de exemplo está disponível em:
`storage/app/public/kml/exemplo.kml`

### 🔍 **Debugging:**

Se houver problemas:
1. Verifique o formato do arquivo KML
2. Confirme que as coordenadas estão corretas
3. Verifique os logs em `storage/logs/laravel.log`
4. Teste com o arquivo de exemplo fornecido

### 📈 **Próximas Melhorias:**

- Suporte a múltiplos anéis
- Validação mais robusta de coordenadas
- Importação em lote de múltiplos arquivos
- Preview do KML antes da importação
- Edição de lotes importados


