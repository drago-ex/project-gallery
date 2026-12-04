<?php declare(strict_types=1);

namespace App\Presentation\Backend\Gallery;

use Drago\UI\Backend\Menu\MenuItem;
use Drago\UI\Backend\Menu\MenuProvider;


/** The item of the gallery (images for the content of articles and pages) in the administration menu of drago-ex/drago-ui. */
final class GalleryMenu implements MenuProvider
{
	public function getItems(): array
	{
		return [new MenuItem('gallery', 'Gallery', 'Backend:Gallery:default', 'bi-images', section: 'content', order: 70)];
	}
}
