<?php

declare(strict_types=1);

namespace lindesbs\MemberQRCode\EventListener;

use chillerlan\QRCode\QRCode;
use chillerlan\QRCode\QROptions;
use Contao\CoreBundle\DependencyInjection\Attribute\AsInsertTag;
use Contao\CoreBundle\InsertTag\InsertTagResult;
use Contao\CoreBundle\InsertTag\OutputType;
use Contao\CoreBundle\InsertTag\ResolvedInsertTag;
use Contao\FrontendTemplate;
use Contao\MemberModel;
use Contao\StringUtil;

// Syntax: {{qrcode::member::type::template::version::scale::alt}}
#[AsInsertTag('qrcode')]
class MemberQRCodeListener
{
    public function __invoke(ResolvedInsertTag $insertTag): InsertTagResult
    {
        $params = $insertTag->getParameters();
        $idOrAlias = $params->get(0);

        $member = $idOrAlias ? MemberModel::findByIdOrAlias($idOrAlias) : null;

        if (!$member) {
            return new InsertTagResult('');
        }

        // FrontendTemplate keeps custom .html5 templates working in Contao 5.7
        $template = new FrontendTemplate($params->get(2) ?: 'vcard_default');
        $template->setData([...$member->row(), 'revTimecode' => date('c')]);

        $vCard = $template->parse();
        $outputType = $params->get(1) ?: QRCode::OUTPUT_IMAGE_PNG;

        if ('raw' === $outputType) {
            return new InsertTagResult(nl2br(StringUtil::specialchars($vCard)), OutputType::html);
        }

        $options = new QROptions([
            'version' => (int) ($params->get(3) ?: 20),
            'outputType' => $outputType,
            'eccLevel' => QRCode::ECC_L,
            'scale' => (int) ($params->get(4) ?: 2),
        ]);

        return new InsertTagResult(
            \sprintf(
                '<img src="%s" alt="%s">',
                (new QRCode($options))->render($vCard),
                StringUtil::specialchars($params->get(5) ?? ''),
            ),
            OutputType::html,
        );
    }
}
