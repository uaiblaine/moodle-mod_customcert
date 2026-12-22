<?php
// This file is part of the customcert module for Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

/**
 * Language strings for the customcert module.
 *
 * @package    mod_customcert
 * @copyright  2013 Mark Nelson <mdjnelson@gmail.com>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

$string['activity'] = 'Atividade';
$string['addcertpage'] = 'Adicionar página';
$string['addelement'] = 'Adicionar elemento';
$string['aligncenter'] = 'Centralizado';
$string['alignleft'] = 'Alinhamento à esquerda';
$string['alignment'] = 'Alinhamento';
$string['alignment_help'] = 'Esta propriedade define o alinhamento horizontal do elemento. Alguns elementos podem não suportar isto, enquanto o comportamento de outros pode ser diferente.';
$string['alignright'] = 'Alinhamento à direita';
$string['awardedto'] = 'Concedido a';
$string['cannotverifyallcertificates'] = 'Você não tem permissão para verificar todos os certificados no site.';
$string['certificate'] = 'Certificado';
$string['certificateissuedbody'] = 'O seu certificado \'{$a->certificatename}\' em {$a->coursefullname} foi emitido. Você pode vê-lo aqui: {$a->url}';
$string['certificateissuedsubject'] = 'O seu certificado foi emitido: {$a->certificatename}';
$string['certificatepage'] = 'Página do certificado';
$string['certificatesperrun'] = 'Certificados por execução';
$string['certificatesperrun_desc'] = 'Informe quantos certificados processar por execução da tarefa agendada; 0 significa que todos os certificados serão processados.';
$string['code'] = 'Código';
$string['codegenerationmethod'] = 'Método de geração do código';
$string['codegenerationmethod_desc'] = 'Escolha entre os dois métodos de geração dos códigos de certificado.';
$string['codegenerationmethod_digitshyphens'] = '0123-4567-8901 (dígitos com hifens)';
$string['codegenerationmethod_upperlowerdigits'] = '6aOdbLEuoC (texto aleatório com maiúsculas, minúsculas e dígitos)';
$string['completionemailed'] = 'O certificado é enviado por e-mail ao estudante';
$string['completionemailed_help'] = 'Se ativado, a atividade é marcada como concluída quando o e-mail com o certificado é enviado ao estudante.';
$string['completionemailedemailerror'] = 'A conclusão por e-mail do certificado exige que \'E-mail dos estudantes\' esteja ativado nesta atividade.';
$string['copy'] = 'Cópia';
$string['coursetimereq'] = 'Minutos necessários no curso';
$string['coursetimereq_help'] = 'Digite aqui a quantidade mínima de tempo, em minutos, que um estudante deve estar conectado ao curso antes de receber o certificado.';
$string['createtemplate'] = 'Criar modelo';
$string['customcert:addinstance'] = 'Adicionar um novo certificado personalizado';
$string['customcert:manage'] = 'Gerenciar um certificado personalizado';
$string['customcert:manageautomaticissuance'] = 'Gerenciar a emissão automática de certificados';
$string['customcert:manageemailothers'] = 'Gerenciar outras configurações de email';
$string['customcert:manageemailstudents'] = 'Gerenciar configuração de email para estudantes';
$string['customcert:manageemailteachers'] = 'Gerenciar configuração de email de professores';
$string['customcert:managelanguages'] = 'Gerenciar idioma no formulário de edição';
$string['customcert:managenotifystudents'] = 'Gerenciar a configuração de notificar estudantes';
$string['customcert:manageprotection'] = 'Gerenciar configuração de proteção';
$string['customcert:managerequiredtime'] = 'Gerenciar configuração de tempo necessário';
$string['customcert:manageverifyany'] = 'Gerenciar configuração de verificação';
$string['customcert:receiveissue'] = 'Receber um certificado';
$string['customcert:verifyallcertificates'] = 'Verificar todos os certificados no site';
$string['customcert:verifycertificate'] = 'Verificar um cerificado';
$string['customcert:view'] = 'Exibir um certificado personalizado';
$string['customcert:viewallcertificates'] = 'Visualizar todos os certificados';
$string['customcert:viewreport'] = 'Exibir relatório do curso';
$string['customcertsettings'] = 'Configurações de certificado personalizado';
$string['customfilenamepattern'] = 'Padrão personalizado de nome de arquivo';
$string['customfilenamepattern_help'] = 'Informe o padrão de nomeação dos arquivos de certificado. Você pode usar marcadores como {firstname}, {lastname}, {group}, {coursename}, {date}.';
$string['deletecertpage'] = 'Excluir página';
$string['deleteconfirm'] = 'Remover confirmação';
$string['deleteelement'] = 'Remover elemento';
$string['deleteelementconfirm'] = 'Tem certeza que deseja excluir este elemento?';
$string['deleteissueconfirm'] = 'Tem certeza de que deseja excluir essa emissão de certificado?';
$string['deleteissuedcertificates'] = 'Excluir certificados emitidos';
$string['deletepageconfirm'] = 'Tem certeza que deseja excluir esta página do certificado?';
$string['deletetemplateconfirm'] = 'Tem certeza que deseja excluir este modelo?';
$string['deliveryoptiondownload'] = 'Enviar para o navegador e forçar a baixar o arquivo';
$string['deliveryoptioninline'] = 'Enviar o arquivo incorporado para o navegador';
$string['deliveryoptions'] = 'Opções de entrega';
$string['description'] = 'Descrição';
$string['downloadallissuedcertificates'] = 'Faça o download de todos os certificados emitidos.';
$string['downloadallissuedcertificatesnonefoundbody'] = 'No momento não há certificados emitidos para incluir no arquivo zip que você solicitou.';
$string['downloadallissuedcertificatesnonefoundsubject'] = 'Nenhum certificado emitido encontrado para baixar';
$string['downloadallissuedcertificatesqueued'] = 'O seu pedido de baixar todos os certificados emitidos entrou na fila. Você receberá uma notificação com o link para baixar o arquivo zip quando ele estiver pronto. O arquivo é temporário e normalmente é removido depois de 24 horas.';
$string['downloadallissuedcertificatesreadybody'] = 'O seu arquivo zip com todos os certificados emitidos está pronto. Você pode baixá-lo aqui: {$a}. O arquivo é temporário e normalmente é removido depois de 24 horas.';
$string['downloadallissuedcertificatesreadysubject'] = 'O download dos seus certificados emitidos está pronto';
$string['downloadallsitecertificates'] = 'Faça o download de todos os certificados do site.';
$string['downloadallsitecertificatesconfirm'] = 'Tem certeza de que deseja colocar na fila o download de todos os certificados do site? Você receberá uma notificação com o link para baixar o arquivo zip quando ele estiver pronto.';
$string['downloadallsitecertificatesdesc'] = 'Isso fará o download de todos os certificados do site em um arquivo zip.';
$string['downloadallsitecertificatesnonefoundbody'] = 'No momento não há certificados no site para incluir no arquivo zip que você solicitou.';
$string['downloadallsitecertificatesnonefoundsubject'] = 'Nenhum certificado do site encontrado para baixar';
$string['downloadallsitecertificatesqueued'] = 'O seu pedido de baixar todos os certificados do site entrou na fila. Você receberá uma notificação com o link para baixar o arquivo zip quando ele estiver pronto.';
$string['downloadallsitecertificatesreadybody'] = 'O seu arquivo zip com todos os certificados do site está pronto. Você pode baixá-lo aqui: {$a}';
$string['downloadallsitecertificatesreadysubject'] = 'O download dos certificados do site está pronto';
$string['draggableelement'] = 'elemento arrastável';
$string['duplicate'] = 'Duplicar';
$string['duplicateconfirm'] = 'Confirmação de duplicar';
$string['duplicatetemplateconfirm'] = 'Tem certeza de que deseja duplicar esse modelo de certificado?';
$string['editcustomcert'] = 'Editar certificado';
$string['editelement'] = 'Editar elemento';
$string['edittemplate'] = 'Editar modelo';
$string['elementdefaultname'] = 'Elemento {$a}';
$string['elementheight'] = 'Altura';
$string['elementheight_help'] = 'Defina a altura do elemento. Se definida como \'0\',  a altura será calculada automaticamente.';
$string['elementname'] = 'Nome do elemento';
$string['elementname_help'] = 'Este será o nome usado para identificar esse elemento ao editar um certificado. Nota: isso não será exibido no PDF.';
$string['elementplugins'] = 'Plugins de elemento';
$string['elements'] = 'Elementos';
$string['elements_help'] = 'Esta é a lista de elementos que serão exibidos no certificado.
Por favor note: Os elementos são apresentados nesta ordem. A ordem pode ser alterada usando as setas ao lado de cada elemento.';
$string['elementwidth'] = 'Largura';
$string['elementwidth_help'] = 'Defina a largura do elemento. Se definida como \'0\', a largura será calculada automaticamente.';
$string['emailnonstudentbody'] = 'O certificado \'{$a->certificatename}\' para \'{$a->userfullname}\' do curso \'{$a->coursefullname}\' está anexado.';
$string['emailnonstudentbodyplaintext'] = 'O certificado \'{$a->certificatename}\' para \'{$a->userfullname}\' para o curso \'{$a->coursefullname}\' está anexado.';
$string['emailnonstudentcertificatelinktext'] = 'Exibir relatório do certificado';
$string['emailnonstudentfooter'] = '<a href="{$a->emailcertificatelink}">{$a->emailcertificatelinktext}</a>.';
$string['emailnonstudentgreeting'] = 'Oi';
$string['emailnonstudentsubject'] = '{$a->coursefullname}: {$a->certificatename}';
$string['emailothers'] = 'Outros emails';
$string['emailothers_help'] = 'Se definido, uma cópia dos certificados emitidos é enviada por e-mail aos endereços informados (separados por vírgula). Esta configuração não emite certificados automaticamente. <strong>Aviso:</strong> definir este campo antes de terminar de criar o certificado pode fazer com que os destinatários recebam certificados incompletos.';
$string['emailstudentbody'] = 'Seu certificado \'{$a->certificatename}\' para o curso \'{$a->coursefullname}\' está anexado.';
$string['emailstudentbodyplaintext'] = 'Seu certificado \'{$a->certificatename}\' para o curso \'{$a->coursefullname}\' está anexado.';
$string['emailstudentcertificatelinktext'] = 'Exibir certificado';
$string['emailstudentfooter'] = '<a href="{$a->emailcertificatelink}">{$a->emailcertificatelinktext}</a>.';
$string['emailstudentgreeting'] = 'Prezado {$a}';
$string['emailstudents'] = 'E-mail dos estudantes';
$string['emailstudents_help'] = 'Se ativado, os certificados são emitidos automaticamente aos estudantes elegíveis e enviados a eles por e-mail. <strong>Aviso:</strong> ativar esta configuração antes de terminar de criar o certificado pode fazer com que os estudantes recebam um certificado incompleto.';
$string['emailstudentsubject'] = '{$a->coursefullname}: {$a->certificatename}';
$string['emailteachers'] = 'E-mail dos professores';
$string['emailteachers_help'] = 'Se ativado, os professores recebem por e-mail uma cópia dos certificados emitidos. Esta configuração não emite certificados automaticamente. <strong>Aviso:</strong> ativar esta configuração antes de terminar de criar o certificado pode fazer com que os professores recebam certificados incompletos.';
$string['errorcreatetempdir'] = 'Não foi possível criar um diretório temporário para o download do certificado.';
$string['errorcreatezip'] = 'Não foi possível criar o arquivo zip de download do certificado.';
$string['errorlockingcertificate'] = 'O certificado está sendo gerado por outra requisição neste momento. Tente novamente.';
$string['errorlockingissue'] = 'O certificado está sendo emitido por outra requisição neste momento. Tente novamente.';
$string['errorstoringcertificate'] = 'Não foi possível guardar o certificado no servidor.';
$string['eventelementcreated'] = 'Elemento de certificado personalizado criado';
$string['eventelementdeleted'] = 'Elemento de certificado personalizado excluído';
$string['eventelementupdated'] = 'Elemento de certificado personalizado atualizado';
$string['eventissuecreated'] = 'Emissão de certificado personalizado criada';
$string['eventissuedeleted'] = 'Emissão de certificado personalizado excluída';
$string['eventpagecreated'] = 'Página de certificado personalizado criada';
$string['eventpagedeleted'] = 'Página de certificado personalizado excluída';
$string['eventpageupdated'] = 'Página de certificado personalizado atualizada';
$string['eventtemplatecreated'] = 'Modelo de certificado personalizado criado';
$string['eventtemplatedeleted'] = 'Modelo de certificado personalizado excluído';
$string['eventtemplateduplicated'] = 'Modelo de certificado personalizado duplicado';
$string['eventtemplateupdated'] = 'Modelo de certificado personalizado atualizado';
$string['exampledatawarning'] = 'Alguns desses valores podem ser apenas um exemplo para garantir que o posicionamento dos elementos seja possível.';
$string['exporttemplate'] = 'Exportar modelo';
$string['font'] = 'Fonte';
$string['font_help'] = 'A fonte usada ao gerar este elemento.';
$string['fontcolour'] = 'Cor';
$string['fontcolour_help'] = 'A cor da fonte.';
$string['fontsize'] = 'Tamanho';
$string['fontsize_help'] = 'O tamanho da fonte em pontos.';
$string['getcustomcert'] = 'Ver certificado';
$string['gradeoutcome'] = 'Resultado';
$string['height'] = 'Altura';
$string['height_help'] = 'Esta é a altura do certificado de PDF em mm. Para referência o papel A4 tem 297 milímetros de altura e o carta tem 279 milímetros de altura.';
$string['importfailed'] = 'Não foi possível importar o modelo. Verifique o arquivo e tente novamente.';
$string['importsuccessful'] = 'Modelo importado com sucesso';
$string['importtemplate'] = 'Importar modelo';
$string['includeinnotvisiblecourses'] = 'Incluir certificados de cursos ou categorias ocultos';
$string['includeinnotvisiblecourses_desc'] = 'Certificados de cursos ocultos, ou de cursos em categoria oculta, não são processados por padrão. Se quiser incluí-los, ative esta configuração.';
$string['invalidcode'] = 'Código inválido fornecido.';
$string['invalidcolour'] = 'Cor inválida escolhida, digite um nome válido de cor HTML, ou uma de seis dígitos, ou a cor hexadecimal de três dígitos.';
$string['invalidelementwidthorheightnotnumber'] = 'Digite um número válido.';
$string['invalidelementwidthorheightzeroallowed'] = 'Insira um número maior ou igual a 0.';
$string['invalidelementwidthorheightzeronotallowed'] = 'Insira um número maior que 0.';
$string['invalidheight'] = 'A altura tem que ser um número válido maior que 0.';
$string['invalidmargin'] = 'A margem tem que ser um número válido maior que 0.';
$string['invalidposition'] = 'Por favor selecione um número positivo para a posição {$a}.';
$string['invalidwidth'] = 'A largura tem que ser um número válido maior do que 0.';
$string['issueautomatically'] = 'Emitir certificados automaticamente';
$string['issueautomatically_help'] = 'Quando ativado, os certificados são emitidos automaticamente aos usuários elegíveis pela tarefa agendada, independentemente de haver destinatários de e-mail.';
$string['keeplocalcopy'] = 'Guardar uma cópia dos certificados gerados';
$string['keeplocalcopy_help'] = 'Quando ativado, uma cópia do certificado é guardada no servidor na primeira vez em que o PDF é gerado. As solicitações seguintes usam o certificado guardado em vez de gerá-lo de novo. Um certificado guardado mantém o idioma em que foi gerado, e as mudanças no modelo do certificado ou no conteúdo dinâmico não o afetam. Desativar esta configuração não exclui os certificados guardados: eles deixam de ser usados enquanto ela estiver desativada e voltam a ser usados se ela for reativada. Um certificado guardado é excluído quando a sua emissão é excluída.';
$string['landscape'] = 'Paisagem';
$string['leftmargin'] = 'Margem esquerda';
$string['leftmargin_help'] = 'Esta é a margem esquerda do certificado PDF em mm.';
$string['listofissuedcertificates'] = 'Certificados emitidos: {$a}';
$string['load'] = 'Carregar';
$string['loadtemplate'] = 'Carregar modelo';
$string['loadtemplatemsg'] = 'Tem certeza de que deseja carregar esse modelo? Isto irá remover todas as páginas e os elementos existentes para este certificado.';
$string['managetemplates'] = 'Gerenciar modelos';
$string['managetemplatesdesc'] = 'Este link o levará a uma nova tela onde você poderá gerenciar os modelos usados pelas atividades de certificados personalizados nos cursos.';
$string['messageprovider:certificateissued'] = 'Notificação de que um certificado foi emitido';
$string['messageprovider:sitecertificatesdownloadready'] = 'Notificação de que um download de certificados do site está pronto';
$string['modify'] = 'Modificar';
$string['modulename'] = 'Certificado personalizado';
$string['modulename_help'] = 'Este módulo permite a geração dinâmica de certificados PDF.';
$string['modulename_link'] = 'Custom_certificate_module';
$string['modulename_summary'] = 'Crie certificados em PDF personalizados para os estudantes, com layouts, imagens e conteúdo dinâmico configuráveis, para reconhecer conquistas, a conclusão do curso ou a participação.';
$string['modulenameplural'] = 'Certificados personalizados';
$string['mycertificates'] = 'Meus certificados';
$string['mycertificatesdescription'] = 'Estes são os certificados que você solicitou por email ou baixou manualmente.';
$string['name'] = 'Nome';
$string['nametoolong'] = 'Você excedeu o comprimento máximo permitido para o nome';
$string['nocustomcerts'] = 'Não há certificados para este curso';
$string['noimage'] = 'Nenhuma imagem';
$string['norecipients'] = 'Nenhum destinatário';
$string['norecipientsfound'] = 'Nenhum destinatário corresponde à sua pesquisa.';
$string['notemplates'] = 'Nenhum modelo';
$string['notifystudents'] = 'Notificar estudantes';
$string['notifystudents_help'] = 'Se definido, os estudantes receberão uma notificação do Moodle quando o certificado deles for emitido. Isso é independente da configuração \'E-mail dos estudantes\' e não anexa o certificado. Os estudantes podem mudar como recebem a notificação nas preferências de notificação. Estudantes que já receberam um certificado não são notificados.';
$string['notissued'] = 'Não concedido';
$string['notverified'] = 'Não verificado';
$string['numbersuffix_nd_as_in_second'] = 'º';
$string['numbersuffix_rd_as_in_third'] = 'º';
$string['numbersuffix_st_as_in_first'] = 'º';
$string['options'] = 'Opções';
$string['page'] = 'Página {$a}';
$string['pluginadministration'] = 'Administração de certificado personalizado';
$string['pluginname'] = 'Certificado personalizado';
$string['portrait'] = 'Retrato';
$string['posx'] = 'Posição X';
$string['posx_help'] = 'Posição em mm a partir do canto superior esquerdo onde você deseja localizar o ponto de referência do elemento na direção x.';
$string['posy'] = 'Posição Y';
$string['posy_help'] = 'Posição em mm a partir do canto superior esquerdo onde você deseja localizar o ponto de referência do elemento na direção y.';
$string['preventcopy'] = 'Impedir cópia';
$string['preventcopy_desc'] = 'Ativar proteção contra cópia.';
$string['preventmodify'] = 'Impedir modificação';
$string['preventmodify_desc'] = 'Ativar proteção contra modificação.';
$string['preventprint'] = 'Impedir impressão';
$string['preventprint_desc'] = 'Habilitar proteção contra impressão.';
$string['print'] = 'Imprimir';
$string['privacy:metadata:core_files'] = 'Arquivos zip temporários dos certificados emitidos, solicitados por um professor, ficam guardados por cerca de 24 horas e depois são removidos. Quando a atividade está configurada para guardar uma cópia dos certificados gerados, o PDF de cada certificado emitido também fica guardado com a emissão, até que ela seja excluída.';
$string['privacy:metadata:core_message'] = 'Os estudantes podem receber uma notificação pelo sistema de mensagens quando o certificado deles é emitido.';
$string['privacy:metadata:customcert_issues'] = 'A lista de certificados emitidos';
$string['privacy:metadata:customcert_issues:code'] = 'O código associado ao certificado';
$string['privacy:metadata:customcert_issues:customcertid'] = 'O ID do certificado';
$string['privacy:metadata:customcert_issues:emailed'] = 'Se o certificado foi ou não enviado por email';
$string['privacy:metadata:customcert_issues:studentemailed'] = 'Se o certificado foi enviado com sucesso por e-mail ao estudante';
$string['privacy:metadata:customcert_issues:timecreated'] = 'A hora em que o certificado foi emitido';
$string['privacy:metadata:customcert_issues:userid'] = 'O ID do usuário que recebeu o certificado';
$string['rearrangeelements'] = 'Reposicionar elementos';
$string['rearrangeelementsheading'] = 'Arrastar e soltar elementos para alterar o local onde eles estão posicionados no certificado.';
$string['receiveddate'] = 'Concedido em';
$string['refpoint'] = 'A localização do ponto de referência';
$string['refpoint_help'] = 'O ponto de referência é a localização de um elemento a partir da qual são determinadas as suas coordenadas x e y. É indicado pelo "+" que aparece no centro ou cantos do elemento.';
$string['replacetemplate'] = 'Substituir';
$string['requiredtimenotmet'] = 'Você deve dedicar pelo menos {$a->requiredtime} minutos ao curso para ter acesso a este certificado.';
$string['returncourse'] = 'Botão de voltar ao curso';
$string['returncourse_desc'] = 'Exibe um botão "Voltar ao curso" na página de visualização do certificado.';
$string['returncourselabel'] = 'Voltar à página do curso';
$string['rightmargin'] = 'Margem direita';
$string['rightmargin_help'] = 'Esta é a margem direita do certificado PDF em mm.';
$string['save'] = 'Salvar';
$string['saveandclose'] = 'Salvar e fechar';
$string['saveandcontinue'] = 'Salvar e continuar';
$string['savechanges'] = 'Salvar alterações';
$string['savechangespreview'] = 'Salvar as alterações e pré-visualizar';
$string['savetemplate'] = 'Salvar modelo';
$string['scheduledtaskconfigdesc'] = 'Configure as opções da tarefa agendada que processa os certificados.';
$string['scheduledtaskconfigheading'] = 'Configuração da tarefa agendada';
$string['search:activity'] = 'Certificado personalizado - informações de atividade';
$string['searchrecipients'] = 'Pesquisar destinatários';
$string['setprotection'] = 'Configurar proteção';
$string['setprotection_help'] = 'Escolha as ações que você deseja impedir que os usuários realizem neste certificado.';
$string['showposxy'] = 'Mostrar posição X e Y';
$string['showposxy_desc'] = 'Mostra a posição x e y na edição de um elemento, permitindo ao usuário especificar com precisão a localização.

Isso não é necessário se você pretende utilizar apenas a funcionalidade de arrastar e soltar para este objetivo.';
$string['storedcertificates'] = 'Certificados guardados';
$string['studentemailedunknown'] = 'Desconhecido (anterior a este recurso)';
$string['subplugintype_customcertelement'] = 'Elemento';
$string['subplugintype_customcertelement_plural'] = 'Elementos';
$string['taskcleanupsitecertificatesdownloads'] = 'Limpar arquivos antigos de download de certificados do site';
$string['taskemailcertificate'] = 'Manipula certificados de e-mail.';
$string['taskgenerateinstancecertificatesdownload'] = 'Gerar arquivo de download dos certificados emitidos';
$string['taskgeneratesitecertificatesdownload'] = 'Gerar arquivo de download dos certificados do site';
$string['taskissuecertificate'] = 'Tarefa de emissão de certificados';
$string['templatename'] = 'Nome do modelo';
$string['templatenameexists'] = 'Este nome de modelo está atualmente em uso, escolha outro.';
$string['topcenter'] = 'Centro';
$string['topleft'] = 'Superior esquerdo';
$string['topright'] = 'Superior direito';
$string['type'] = 'Tipo';
$string['unknownelementtype'] = 'Tipo de elemento desconhecido';
$string['uploadimage'] = 'Carregar imagem';
$string['uploadimagedesc'] = 'Este link o levará a uma nova tela onde você poderá fazer o envio de imagens. As imagens carregadas usando esse método estarão disponíveis em todo o site para todos os usuários que podem criar um certificado.';
$string['useadhoc'] = 'Usar tarefa ad-hoc de e-mail de certificado';
$string['useadhoc_desc'] = 'Quando ativado, os e-mails relativos a certificados são tratados imediatamente por uma tarefa ad-hoc criada para cada emissão. Quando desativado, os e-mails são tratados pela tarefa agendada normal.

Ativar esta opção pode melhorar o desempenho da tarefa agendada, transferindo o processamento de e-mails para tarefas ad-hoc.';
$string['usecustomfilename'] = 'Usar padrão personalizado de nome de arquivo';
$string['usecustomfilename_help'] = 'Se ativado, você pode definir um padrão personalizado de nome de arquivo para os certificados usando marcadores. Os marcadores são {FIRST_NAME}, {LAST_NAME}, {GROUP_NAME}, {COURSE_SHORT_NAME}, {COURSE_FULL_NAME} e {ISSUE_DATE}.';
$string['verified'] = 'Verificado';
$string['verify'] = 'Verificar';
$string['verifyallcertificates'] = 'Permitir verificar todos os certificados';
$string['verifyallcertificates_desc'] = 'Quando essa configuração é habilitada, qualquer pessoa (incluindo usuários não conectados) pode acessar o link \'{$a}\' para verificar qualquer certificado no site, em vez de precisar acessar o link de verificação para cada certificado.

Nota - isto aplica-se apenas aos certificados em que "Permitir que qualquer pessoa verifique um certificado" tenha sido definido como "Sim" nas configurações do certificado.';
$string['verifycertificate'] = 'Verificar certificado';
$string['verifycertificateanyone'] = 'Permitir que qualquer pessoa verifique um certificado.';
$string['verifycertificateanyone_help'] = 'Essa configuração permite que qualquer pessoa com o link de verificação de certificado (incluindo usuários não autenticados) verifique um certificado.';
$string['verifycertificatedesc'] = 'Este link levará você a uma nova tela onde você poderá verificar os certificados no site';
$string['width'] = 'Largura';
$string['width_help'] = 'Esta é a largura do certificado de PDF em mm. Para referência o papel A4 tem 210 milímetros de largura e carta tem 216 milímetros de largura.';
