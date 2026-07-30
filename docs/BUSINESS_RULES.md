# BUSINESS_RULES.md — Regras de Negócio

Regras gerais do sistema. Regras específicas por módulo em sua fase.

## 1. Instalação

- Um lava-jato por banco de dados
- Nenhum compartilhamento de dados entre clientes
- Cada cliente controla seus dados via Settings
- Backup responsabilidade do cliente

## 2. Preços & Dinheiro

- Valores sempre em centavos (DECIMAL 15,2)
- Sem uso de `float` ou `double`
- Reais brasileiros (R$ / BRL)
- Arredondamento: sempre para 2 casas decimais
- Negativo: não permitir preço negativo de serviço

## 3. Clientes

- Um CPF/CNPJ por cliente (deve ser único no banco)
- Um cliente pode ter múltiplos veículos
- Histórico de serviços por cliente

## 4. Veículos

- Uma placa por veículo (deve ser única)
- Um veículo pertence a um único cliente
- Histórico de serviços por veículo

## 5. Serviços

- Preço fixo por tipo de serviço
- Um serviço pode ser usado em múltiplas ordens
- Duração estimada (para agendamento)
- Possibilidade de ativar/desativar serviço

## 6. Agendamento

- Um horário só pode ter um cliente por vez
- Duração: baseada no serviço selecionado
- Horários de funcionamento: configuráveis (Settings)
- Status: agendado, em atendimento, cancelado, concluído

## 7. Ordens de Serviço

- Uma ordem tem um cliente, um veículo
- Uma ordem pode ter múltiplos serviços
- Total = soma de preços dos serviços
- Status: pending, in_progress, completed, cancelled
- Não permitir deletar ordem com serviço concluído (soft delete)

## 8. Pagamento

- Métodos: dinheiro, débito, crédito, Pix, cheque (futuro)
- Uma ordem pode ter múltiplos pagamentos (split)
- Recibo gerado automaticamente
- Estorno: criar registro de devolução

## 9. Caixa

- Um caixa por dia
- Abertura: saldo inicial informado
- Fechamento: saldo final calculado
- Divergência: saldo esperado vs real (auditoria)
- Histórico: mês/ano

## 10. Funcionários

- Um funcionário pode atender múltiplas ordens
- Comissão: % sobre valor do serviço
- Cálculo automático: ordem concluída → comissão registrada

## 11. Estoque (Futuro)

- Quantidade mínima: alertar quando atingir
- Entrada: compra, devolução
- Saída: uso (manual), perda
- Inventário: conferência física

## 12. Relatórios

- Receita: por período
- Clientes: novos, ativos, inativos
- Serviços: mais populares
- Funcionários: produtividade, comissões
- Financeiro: fluxo de caixa

## 13. Segurança & Auditoria

- Registrar quem criou/alterou/deletou cada registro
- Logs de login/logout
- Alterações sensíveis (preço, cliente, pagamento): auditoria
- Soft deletes em dados importantes

## 14. Datas & Horários

- Timezone: America/Sao_Paulo (sempre)
- Formato exibição: dd/mm/yyyy HH:mm
- Agendamento: blocos de 15, 30 ou 60 minutos (configurável)

## 15. Locais

- Cidade: campo editável em Settings
- Estado: campo editável em Settings
- CNPJ: obrigatório (para recibos)

## Regras Futuros Módulos (a confirmar)

### Fidelidade
- [ ] Um cliente pode aderir a um plano
- [ ] Plano: N lavagens por R$ X
- [ ] Próxima lavagem: consumir do plano ou pagar avulso
- [ ] Cupons: desconto automático aplicado

### Comunicação
- [ ] SMS/WhatsApp: confirmação de agendamento
- [ ] Email: recibo de serviço
- [ ] Notificação: caixa descaixado, estoque baixo

### Finance
- [ ] Conta a receber: única por ordem (gera automaticamente)
- [ ] Conta a pagar: multiple por fornecedor
- [ ] Juros: aplicar se vencer (futuro)

---

**Última atualização**: 30/07/2026
**Versão**: 0.1.0

Regras específicas por módulo serão adicionadas em suas fases.
