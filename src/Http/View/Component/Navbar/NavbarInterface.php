<?php
namespace Plinct\Cms\Http\View\Component\Navbar;

interface NavbarInterface
{
	/**
	 * @param string|null $title
	 */
	public function setTitle(?string $title): static;

	/**
	 * @param array|null $search
	 */
	public function setSearch(?array $search): static;

  /**
   * @param string $type
   */
  public function type(string $type): static;

  /**
   * @param int $level
   */
  public function level(int $level): static;

  /**
   * @param string $link
   * @param string $text
   */
  public function newTab(string $link, string $text): static;

  /**
   * @param string $title
   */
  public function title(string $title): static;

  /**
   * @param $content
   */
  public function content($content): static;

	/**
	 * @param array $dataPropertiesValue
	 */
  public function search(array $dataPropertiesValue = []): static;

	/**
	 * @param array $modulesAvailable
	 */
	public function setModulesAvailable(array $modulesAvailable): static;

  /**
   * @return array
   */
  public function ready(): array;
}
